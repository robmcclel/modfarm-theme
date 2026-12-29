(function(wp) {
  'use strict';
  const {createElement: el, Fragment, useEffect, useRef, useState} = wp.element;
  const {InspectorControls, useBlockProps} = wp.blockEditor;
  const {PanelBody, SelectControl, ToggleControl, RangeControl, TextControl, Button, ColorPalette, BaseControl, Notice} = wp.components;
  const SSR = wp.serverSideRender.default || wp.serverSideRender;
  const options = list => list.map(([value,label]) => ({value,label}));
  const groupModes = options([['none','No groups'],['series','One tab per series'],['genre','Genre'],['subgenre','Subgenre'],['world','Fictional world'],['author','Author'],['tag','Book tag'],['language','Book language'],['custom','Custom groups']]);
  const labelSources = options([['group','Group name'],['group-subtitle','Custom group subtitle'],['series','Series title'],['genre','Primary genre'],['subgenre','Subgenre(s)'],['discovery','Discovery Label'],['hook','Marketing Hook'],['pitch','Short Pitch']]);
  const labelFonts = options([['inherit','Inherit'],['heading','Site heading font'],['body','Site body font']]);
  const labelWeights = options([['default','Default'],['400','Regular'],['500','Medium'],['600','Semibold'],['700','Bold']]);
  const layouts = options([['carousel','Showcase carousel'],['directory','Series directory'],['gallery','Series gallery'],['showcase','Interactive showcase']]);
  wp.blocks.registerBlockType('modfarm/series-explorer', {
    title: 'Series Explorer', category: 'modfarm-theme', icon: 'book-alt',
    edit({attributes:a,setAttributes:write}) {
      const [catalog,setCatalog] = useState({});
      const [failure,setFailure] = useState(false);
      const [loading,setLoading] = useState(true);
      const preview = useRef(null);
      useEffect(() => {
        let alive = true;
        wp.apiFetch({path:'/modfarm/v1/series-explorer-options'}).then(data => {if(alive) {setCatalog(data);setLoading(false);}}).catch(() => {if(alive) {setFailure(true);setLoading(false);}});
        return () => {alive=false;};
      },[]);
      useEffect(() => {
        const root = preview.current;
        if (!root) return;
        const render = () => window.ModFarmSeriesExplorerInit?.(root);
        const observer = new MutationObserver(render);
        const stopLinks = event => {if(event.target.closest('.mfse a')) event.preventDefault();};
        root.addEventListener('click',stopLinks); observer.observe(root,{childList:true,subtree:true}); render();
        return () => {observer.disconnect();root.removeEventListener('click',stopLinks);};
      },[]);
      const set = key => value => write({[key]:value});
      const select = (key,label,choices,help) => el(SelectControl,{key,label,value:a[key],options:choices,onChange:set(key),help});
      const toggle = (key,label,help) => el(ToggleControl,{key,label,checked:!!a[key],onChange:set(key),help});
      const range = (key,label,min,max,step=1) => el(RangeControl,{key,label,value:a[key],min,max,step,onChange:set(key)});
      const text = (key,label) => el(TextControl,{key,label,value:a[key],onChange:set(key)});
      const preserve = (choices,values) => {
        const present = new Set(choices.map(c=>c.value));
        return choices.concat((values||[]).filter(v=>v&&!present.has(v)).map(v=>({value:v,label:v+' (unavailable)'})));
      };
      const scope = (facet,label) => select(facet+'Scope',label,[{label:'Any',value:''},...preserve(catalog[facet]||[],[a[facet+'Scope']])]);
      const curated = a.seriesSlugs || [];
      const groups = a.customGroups || [];
      const editGroup = (index,changes) => write({customGroups:groups.map((group,i)=>i===index?{...group,...changes}:group)});
      const move = (items,index,delta,key) => {const next=items.slice();const target=index+delta;if(target<0||target>=next.length)return;[next[index],next[target]]=[next[target],next[index]];write({[key]:next});};
      const orderButtons = (items,index,key) => el('div',{className:'mfse-order-buttons'},el(Button,{size:'small',variant:'secondary',disabled:index===0,onClick:()=>move(items,index,-1,key),'aria-label':'Move up'},'↑'),el(Button,{size:'small',variant:'secondary',disabled:index===items.length-1,onClick:()=>move(items,index,1,key),'aria-label':'Move down'},'↓'));
      const seriesChoices = preserve(catalog.series||[],curated);
      const color = (key,label) => el(BaseControl,{key,label,help:'Clear to inherit the default.'},el(ColorPalette,{value:a[key]||undefined,onChange:value=>write({[key]:value||''})}));
      return el(Fragment,null,
        el(InspectorControls,null,
          el(PanelBody,{title:'Content source'},
            failure && el(Notice,{status:'error',isDismissible:false},'Catalog choices could not be loaded. Check the Theme REST endpoint.'),
            loading && el('p',null,'Loading catalog choices…'),
            select('source','Series source',options([['all','All series'],['selected','Selected series']])),
            a.source==='selected' && el(Fragment,null,
              el(SelectControl,{label:'Include series',multiple:true,disabled:loading||failure,value:curated,options:seriesChoices,onChange:values=>write({seriesSlugs:[...curated.filter(v=>values.includes(v)),...values.filter(v=>!curated.includes(v))]})}),
              a.sortBy==='manual' && curated.map((slug,index)=>el('div',{key:slug},seriesChoices.find(c=>c.value===slug)?.label||slug,orderButtons(curated,index,'seriesSlugs')))),
            scope('genre','Genre / subgenre scope'),scope('author','Author scope'),scope('world','World scope'),scope('tag','Book tag scope'),scope('language','Book language scope'),
            el('p',null,'Genre uses the Series classification. Author, tag and language are matched against published books; language limits the starting book and displayed count.'),
            select('sortBy','Series ordering',options([['name','Series name'],['latest','Latest book publication date'],['count','Book count'],['manual','Selected series order']]))),
          el(PanelBody,{title:'Grouping'},
            select('groupBy','Group series by',groupModes),
            a.groupBy==='genre' && select('genreLevel','Genre level',options([['root','Top-level genre'],['branch','Immediate branches under scope (or top-level genre)'],['primary','Primary classified genre']])),
            a.groupBy==='custom' && el(Fragment,null,
              el('p',null,'Curate reader-facing groups without changing catalog taxonomy. A series may belong to multiple groups.'),
              groups.map((group,index)=>el('div',{key:index,className:'mfse-custom-group'},
                el(TextControl,{label:'Group name',value:group.name||'',onChange:name=>editGroup(index,{name})}),
                el(TextControl,{label:'Subtitle (optional)',value:group.subtitle||'',onChange:subtitle=>editGroup(index,{subtitle})}),
                el(SelectControl,{label:'Series in group',multiple:true,disabled:loading||failure,value:group.series||[],options:preserve(catalog.series||[],group.series),onChange:series=>editGroup(index,{series:[...(group.series||[]).filter(v=>series.includes(v)),...series.filter(v=>!(group.series||[]).includes(v))]})}),
                orderButtons(groups,index,'customGroups'),
                el(Button,{isDestructive:true,onClick:()=>write({customGroups:groups.filter((_,i)=>i!==index)})},'Remove group'))),
              el(Button,{variant:'secondary',onClick:()=>write({customGroups:[...groups,{name:'',subtitle:'',series:[]}]})},'Add group')),
            !['none','series'].includes(a.groupBy) && toggle('includeOther','Include ungrouped series','Keep series without a matching group discoverable.')),
          el(PanelBody,{title:'Presentation'},
            select('layout','Layout',layouts),
            ['directory','gallery'].includes(a.layout) && range('perView','Series per page',1,24),
            a.layout==='gallery' && range('columns','Gallery columns',1,5),
            select('heightMode','Panel height',options([['auto','Automatic'],['minimum','Minimum height'],['equal','Equalized panels']])),
            a.heightMode!=='auto' && range('minHeight','Minimum panel height (px)',0,900,20),
            select('imageSource','Image source',options([['series','Series image'],['cover','Starting book cover'],['hero','Series hero image']])),
            toggle('showImage','Show series image'),
            a.showImage && select('imageRatio','Image ratio',options([['2/3','Book cover (2:3)'],['1/1','Square'],['4/3','Landscape (4:3)'],['16/9','Wide (16:9)']])),
            ['carousel','showcase'].includes(a.layout) && toggle('showHero','Show hero artwork')),
          el(PanelBody,{title:'Navigation',initialOpen:false},
            select('orientation','Tab orientation',options([['vertical','Vertical'],['horizontal','Horizontal']])),
            a.orientation==='vertical' && range('navWidth','Navigation width (%)',20,50),
            select('mobileNav','Mobile navigation',options([['select','Dropdown'],['tabs','Scrollable tabs'],['accordion','Accordion · expandable groups']])),
            select('tabStyle','Tab style',options([['filled','Filled'],['outline','Outlined'],['underline','Underline']])),
            toggle('showGroupCount','Show group series counts'),color('navBackground','Tab background'),color('navText','Tab text'),color('activeBackground','Active tab / action background'),color('activeText','Active tab / action text'),color('panelBackground','Panel background')),
          el(PanelBody,{title:'Navigation labels',initialOpen:false},
            select('navPrimaryLabel','Primary label',labelSources,'Missing labels fall back to the group name; a missing Discovery Label first tries the series genre.'),
            select('navPrimaryFont','Primary font',labelFonts),
            select('navPrimaryWeight','Primary weight',labelWeights),
            range('navPrimaryScale','Primary size (% of inherited size)',50,180,1),
            select('navSecondaryLabel','Secondary label',[{value:'none',label:'None'},...labelSources],'Marketing fields are used only when the group represents one series. Multi-series tabs use their own group labels.'),
            a.navSecondaryLabel!=='none' && el(Fragment,null,
              select('navSecondaryFont','Secondary font',labelFonts),
              select('navSecondaryWeight','Secondary weight',labelWeights),
              range('navSecondaryScale','Secondary size (% of inherited size)',50,180,1))),
          el(PanelBody,{title:'Display elements',initialOpen:false},
            toggle('showGenre','Primary genre'),toggle('showCount','Book count'),
            el(SelectControl,{label:'Description',value:['short','long'].includes(a.descriptionMode)?'full':a.descriptionMode,options:options([['full','Full'],['hook','Marketing Hook'],['pitch','Short Pitch'],['none','None']]),onChange:set('descriptionMode'),help:'Uses the saved Series description or the selected Marketing field.'}),
            a.descriptionMode!=='hook' && toggle('showHook','Show marketing hook above description'),
            toggle('showPraise','Featured praise & promotional recognition','Uses public, featured entries from Series Marketing.'),
            a.showPraise && range('praiseLimit','Maximum featured entries',1,8),
            toggle('showAbout','About the Series'),
            toggle('showWorld','Published world overview (spoiler-safe)'),
            toggle('showStart','Starting book link'),a.showStart && text('startLabel','Starting book button'),text('seriesLabel','Series button'))),
        el('div',useBlockProps({ref:preview}),
          a.source==='selected'&&!curated.length?el('p',{className:'mfse-editor-empty'},'Select one or more series in Content source.'):
          el(SSR,{block:'modfarm/series-explorer',attributes:a,EmptyResponsePlaceholder:()=>el('p',{className:'mfse-editor-empty'},'No published series match these settings. Check the Series classification or filters.')})));
    },
    save(){return null;}
  });
})(window.wp);

