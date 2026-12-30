(function(wp) {
  'use strict';
  const {createElement:el, Fragment, useEffect, useRef, useState}=wp.element;
  const {InspectorControls,useBlockProps,RichText}=wp.blockEditor;
  const {PanelBody, SelectControl, RangeControl, ToggleControl, TextControl, Button, Notice, ColorPalette, BaseControl}=wp.components;
  const SSR=wp.serverSideRender.default||wp.serverSideRender;
  const config=window.modfarmSeriesFeatureConfig;
  const Composer=window.ModFarmCompositeRegions.Composer;
  const options=map=>Object.entries(map).map(([value,label])=>({value,label}));
  const preserve=(choices,selected)=>[...choices,...(selected||[]).filter(v=>v&&!choices.some(c=>c.value===v)).map(value=>({value,label:value+' (unavailable)'}))];
  const widthFor=layout=>layout==='compact'?28:layout==='split'?38:50;
  const clone=o=>JSON.parse(JSON.stringify(o));
  function WorldPicker({element:e,write,seriesOptions}) {
    const [choices,setChoices]=useState([]);
    const [state,setState]=useState('idle');
    useEffect(()=>{
      let alive=true;
      setChoices([]);
      if(!e.series){setState('idle');return;}
      setState('loading');
      wp.apiFetch({path:'/modfarm/v1/series-feature-world?series='+encodeURIComponent(e.series)}).then(data=>{
        if(alive){setChoices(Array.isArray(data)?data:[]);setState('ready');}
      }).catch(()=>{if(alive)setState('error');});
      return ()=>{alive=false;};
    },[e.series]);
    return el(Fragment,null,
      el(SelectControl,{label:'Owning series',value:e.series||'',options:[{value:'',label:'Select a series'},...preserve(seriesOptions,[e.series])],
        onChange:series=>write({series,ids:[]})}),
      e.series&&el(SelectControl,{label:'Choose public world entries',multiple:true,value:e.ids||[],disabled:state!=='ready',options:preserve(choices,e.ids),
        onChange:ids=>write({ids:[...(e.ids||[]).filter(id=>ids.includes(id)),...ids.filter(id=>!(e.ids||[]).includes(id))]}),
        help:state==='error'?'Unable to load World entries.':state==='loading'?'Loading…':'Only published, public and spoiler-free entries are available.'}),
      (e.ids||[]).map((id,i)=>el('div',{key:id,className:'mfsf-series-order'},
        el('span',null,choices.find(c=>c.value===id)?.label||'Unavailable entry'),
        el(Button,{size:'small',icon:'arrow-up-alt2',label:'Move entry up',disabled:i===0,onClick:()=>{const ids=e.ids.slice();[ids[i],ids[i-1]]=[ids[i-1],ids[i]];write({ids});}}),
        el(Button,{size:'small',icon:'arrow-down-alt2',label:'Move entry down',disabled:i===e.ids.length-1,onClick:()=>{const ids=e.ids.slice();[ids[i],ids[i+1]]=[ids[i+1],ids[i]];write({ids});}}))));
  }
  function ElementFields({element:e,write,seriesOptions}) {
    const select=(key,label,values,help)=>el(SelectControl,{key,label,value:e[key]??'',options:options(values),onChange:v=>write({[key]:v}),help});
    const text=(key,label,help)=>el(TextControl,{key,label,value:e[key]||'',onChange:v=>write({[key]:v}),help});
    const toggle=(key,label)=>el(ToggleControl,{key,label,checked:!!e[key],onChange:v=>write({[key]:v})});
    const range=(key,label,min,max)=>el(RangeControl,{key,label,value:e[key],min,max,onChange:v=>write({[key]:v??config.elements[e.type].defaults[key]})});
    const heading=()=>text('heading','Optional heading','Leave blank to show content without an extra heading.');
    switch(e.type){
      case 'artwork':return el(Fragment,null,select('source','Image source',{hero:'Series hero image',series:'Series image',cover:'First available book cover'}),select('ratio','Image proportions',{wide:'Wide (16:9)',cinema:'Cinematic (2.7:1)',portrait:'Portrait (2:3)',square:'Square',natural:'Original proportions'},'In Cinematic overlay, the first Top artwork becomes the background.'),select('position','Image crop',{top:'Top',center:'Center',bottom:'Bottom'}));
      case 'title':return select('level','Heading level',{'1':'H1','2':'H2','3':'H3','4':'H4'});
      case 'metadata':return el(Fragment,null,select('classification','Classification label',{discovery:'Discovery Label (genre fallback)',genre:'Primary genre',subgenre:'Subgenre(s)',none:'None'}),toggle('count','Book count'),toggle('status','Publication status'));
      case 'description':return el(Fragment,null,select('source','Description',{full:'Full',hook:'Marketing Hook',pitch:'Short Pitch',about:'About the Series'}),heading());
      case 'coverage':return el(Fragment,null,range('limit','Maximum featured entries',1,8),heading());
      case 'comparables':return el(Fragment,null,range('limit','Maximum public comparisons',1,8),heading());
      case 'world-overview':return heading();
      case 'world-elements':return el(Fragment,null,select('kind','World element selection',{...config.worldTypes,selected:'Handpicked entries'}),e.kind==='selected'&&el(WorldPicker,{element:e,write,seriesOptions}),range('limit','Maximum entries',1,8),select('detail','Description',{summary:'Summary',full:'Summary and full description'}),toggle('images','Include images'),heading());
      case 'actions':return el(Fragment,null,toggle('start','Start reading link'),e.start&&text('startLabel','Start reading label'),toggle('series','Explore series link'),e.series&&text('seriesLabel','Explore series label','Automatically omitted on the Series archive itself.'),text('customLabel','Custom action label'),text('customUrl','Custom action URL','An optional link, e.g. side stories or a reading guide.'));
      case 'books':return el(Fragment,null,select('display','Book card style',{covers:'Covers only',cards:'Standard book cards'}),range('columns','Books per row (desktop)',2,8),heading());
      case 'text':return el(BaseControl,{label:'Custom text',help:'Rich text for this feature only. Canonical Series data is not changed.'},el(RichText,{tagName:'div',className:'mfsf-custom-richtext',value:e.html||'',allowedFormats:['core/bold','core/italic','core/link'],onChange:html=>write({html}),placeholder:'Write custom text…','aria-label':'Custom text'}));
    }
    return null;
  }
  wp.blocks.registerBlockType('modfarm/series-feature',{
    title:'Series Feature',category:'modfarm-theme',icon:'layout',
    edit({attributes:a,setAttributes:write}){
      const [catalog,setCatalog]=useState([]);
      const [loading,setLoading]=useState(true);
      const [error,setError]=useState(false);
      const [preset,setPreset]=useState('series-intro');
      const [previewSlug,setPreviewSlug]=useState('');
      const root=useRef(null);
      const colors=wp.data.useSelect(select=>select('core/block-editor')?.getSettings()?.colors||[],[]);
      useEffect(()=>{
        let alive=true;
        wp.apiFetch({path:'/modfarm/v1/series-explorer-options'}).then(data=>{if(alive){setCatalog(data.series||[]);setLoading(false);}}).catch(()=>{if(alive){setLoading(false);setError(true);}});
        return ()=>{alive=false;};
      },[]);
      useEffect(()=>{
        const node=root.current;
        if(!node)return;
        const stop=event=>{if(event.target.closest('a'))event.preventDefault();};
        node.addEventListener('click',stop);
        return ()=>node.removeEventListener('click',stop);
      },[]);
      const slugs=a.seriesSlugs||[];
      const choices=preserve(catalog,slugs);
      const update=key=>value=>write({[key]:value});
      const selectedAttrs=a.source==='auto'&&previewSlug?{...a,source:'selected',seriesSlugs:[previewSlug]}:a;
      const regions=a.regions||clone(config.presets['series-intro'].regions);
      const regionStyle=name=>{
        const styles=a.regionStyles||{};
        const current=styles[name]||{};
        const set=(key,v)=>write({regionStyles:{...styles,[name]:{...current,[key]:v||''}}});
        return el('details',{className:'mfsf-region-style'},
          el('summary',null,'Region styling'),
          el(SelectControl,{label:'Text alignment',value:current.align||'',options:options({'':'Inherit',left:'Left',center:'Center',right:'Right'}),onChange:v=>set('align',v)}),
          ['background','text'].map(key=>el(BaseControl,{key,label:key==='background'?'Region background':'Region text'},el(ColorPalette,{colors,value:current[key]||undefined,onChange:v=>set(key,v)}))));
      };
      return el(Fragment,null,
        el(InspectorControls,null,
          el(PanelBody,{title:'Series source',initialOpen:true},
            el(SelectControl,{label:'Series source',value:a.source,options:options({auto:'Current series (automatic)',selected:'Selected series',all:'All series'}),onChange:update('source')}),
            error&&el(Notice,{status:'warning',isDismissible:false},'Series choices could not be loaded. Check the catalog endpoint.'),
            loading&&el('p',null,'Loading series…'),
            a.source==='selected'&&el(Fragment,null,
              el(SelectControl,{label:'Select one or more series',multiple:true,value:slugs,options:choices,disabled:loading||error,
                help:'Multiple selections create one feature per series in this order.',onChange:values=>write({seriesSlugs:[...slugs.filter(v=>values.includes(v)),...values.filter(v=>!slugs.includes(v))]})}),
              slugs.map((slug,i)=>el('div',{className:'mfsf-series-order',key:slug},
                el('span',null,choices.find(c=>c.value===slug)?.label||slug),
                el(Button,{size:'small',icon:'arrow-up-alt2',label:'Move series up',disabled:i===0,onClick:()=>{const next=slugs.slice();[next[i],next[i-1]]=[next[i-1],next[i]];write({seriesSlugs:next});}}),
                el(Button,{size:'small',icon:'arrow-down-alt2',label:'Move series down',disabled:i===slugs.length-1,onClick:()=>{const next=slugs.slice();[next[i],next[i+1]]=[next[i+1],next[i]];write({seriesSlugs:next});}})))),
            a.source==='auto'&&el(SelectControl,{label:'Editor preview series',help:'Preview only. On the website, this block follows the current Series archive or a Book assigned to exactly one Series.',value:previewSlug,disabled:loading||error,options:[{value:'',label:'Use current context'},...catalog],onChange:setPreviewSlug}),
            a.source==='all'&&el('p',null,'Creates a feature for every series with public books, in alphabetical order. Use a selected list when you want to control priority.')),
          el(PanelBody,{title:'Layout and presets',initialOpen:true},
            el(SelectControl,{label:'Layout',value:a.layout,options:options(config.layouts),onChange:layout=>write({layout,columnWidth:widthFor(layout)})}),
            el(RangeControl,{label:'Left column width (%)',value:a.columnWidth,min:25,max:75,onChange:v=>write({columnWidth:v??widthFor(a.layout)})}),
            el(RangeControl,{label:'Region spacing (px)',value:a.regionGap,min:0,max:64,onChange:v=>write({regionGap:v??20})}),
            el(ToggleControl,{label:'Right column first on mobile',checked:!!a.reverseMobile,onChange:update('reverseMobile')}),
            a.layout==='overlay'&&el(RangeControl,{label:'Artwork dim (%)',value:a.overlayDim,min:40,max:90,onChange:v=>write({overlayDim:v??68})}),
            el(SelectControl,{label:'Start from a preset',value:preset,options:Object.entries(config.presets).map(([value,p])=>({value,label:p.label})),onChange:setPreset,help:'Applying a preset replaces the current region arrangement and custom text. Layout changes alone retain your content.'}),
            el(Button,{variant:'secondary',onClick:()=>{const p=config.presets[preset];if(window.confirm('Replace the current regions with '+p.label+'? Custom text in these regions will be removed.'))write({layout:p.layout,columnWidth:widthFor(p.layout),regions:clone(p.regions),regionStyles:{}});}},'Apply preset')),
          el(PanelBody,{title:'Content regions',initialOpen:true},
            el('p',null,'Add, arrange or move elements. Empty content is omitted automatically.'),
            el(Composer,{regionLabels:config.regions,regions,elements:config.elements,onChange:update('regions'),
              renderFields:(element,change)=>el(ElementFields,{element,write:change,seriesOptions:choices}),renderStyle:regionStyle}))),
        el('div',useBlockProps({className:'mfsf-editor'}),
          el('div',{ref:root},a.source==='selected'&&!slugs.length
            ?el(Notice,{status:'info',isDismissible:false},'Select a series in the block settings.')
            :el(SSR,{block:'modfarm/series-feature',attributes:selectedAttrs,httpMethod:'POST',
              EmptyResponsePlaceholder:()=>el(Notice,{status:'info',isDismissible:false},'No public Series content in this context. Select a series for preview or add content to the Series workspace.')}))));
    },
    save:()=>null
  });
})(window.wp);
