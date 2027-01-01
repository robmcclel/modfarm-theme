(function (wp) {
    'use strict';
    const {createElement: el, Fragment, useState, useEffect, useRef} = wp.element;
    const {InspectorControls, useBlockProps} = wp.blockEditor;
    const {PanelBody, SelectControl, TextControl, ToggleControl, RangeControl, Button, ColorPalette, BaseControl, Notice, ButtonGroup} = wp.components;
    const types = [ ['all', 'All coverage'], ['author-endorsement', 'Author endorsements'], ['editorial-review', 'Editorial reviews'], ['reader-review', 'Reader reviews'], ['media-coverage', 'Articles / features'], ['interview', 'Interviews'], ['award', 'Award recognition'], ['comparison-blurb', 'Comparison / blurbs'], ['other', 'Other'] ].map(([value,label]) => ({value,label}));
    const layouts = [ ['cards', 'Quote cards', '▤ ▤ ▤'], ['editorial', 'Editorial rows', '❝ ━━━'], ['feature', 'Featured quote', '❝ ━━ ❞'], ['compact', 'Compact list', '☰'] ];
    const defaults = () => ({id: 'coverage-default', title: 'Reviews & coverage', enabled: true, type: 'all', featured: false, limit: 12, layout: 'cards', columns: 3, width: 'main', headingAlign: 'inherit', textAlign: 'inherit', showHeading: true, showTitles: true, showSource: true, showDate: false, background: '', text: '', accent: ''});
    const newId = () => 'coverage-' + (window.crypto?.randomUUID?.() || Date.now().toString(36) + Math.random().toString(36).slice(2));
    const alignments = ['inherit','left','center','right'].map(value => ({value,label: value === 'inherit' ? 'Use inherited alignment' : value[0].toUpperCase() + value.slice(1)}));
    const decode = value => { const doc = new DOMParser().parseFromString(value || '', 'text/html'); return doc.body.textContent || ''; };
    function Colors({value, change, help}) {
        return el(Fragment, {}, ...['background','text','accent'].map(key => el(BaseControl, {key, label: key[0].toUpperCase() + key.slice(1), help}, el(ColorPalette, {value: value[key] || undefined, onChange: color => change({[key]: color || ''})}))));
    }
    wp.blocks.registerBlockType('modfarm/reviews-coverage', {
        title: 'Reviews & Coverage', category: 'modfarm-theme', icon: 'format-quote',
        edit({attributes: a, setAttributes, context}) {
            const regions = a.regions === null || a.regions === undefined ? [defaults()] : a.regions;
            const preview = useRef(null);
            const [search, setSearch] = useState(''); const [choices,setChoices] = useState([]); const [selected,setSelected] = useState(null); const [error,setError] = useState('');
            const editor = wp.data.useSelect(select => { const e = select('core/editor'); return {id: e?.getCurrentPostId?.(), type: e?.getCurrentPostType?.()}; }, []);
            const currentId = context?.postId || editor.id;
            const currentType = context?.postType || editor.type;
            const manual = a.placement === 'manual';
            const series = a.sourceKind === 'series';
            const entityId = series ? a.seriesId : a.bookId;
            const route = series ? '/wp/v2/book-series' : '/wp/v2/book';
            const entityLabel = series ? 'Series' : 'Book';
            useEffect(() => {
                const root = preview.current; if (!root) return;
                const init = () => window.ModFarmCoverageInit?.(root);
                const observer = new MutationObserver(init); observer.observe(root,{childList:true,subtree:true}); init();
                return () => observer.disconnect();
            }, []);
            useEffect(() => {
                if (!manual) return;
                let active = true;
                const timer = setTimeout(() => wp.apiFetch({path: route + '?per_page=30&' + (series ? 'hide_empty=false&orderby=name&order=asc&_fields=id,name&search=' : 'status=publish&orderby=title&order=asc&_fields=id,title&search=') + encodeURIComponent(search)}).then(rows => {if (active) {setChoices(rows);setError('');}}).catch(() => {if (active) setError(entityLabel + ' choices could not be loaded. Check that BMS is active.');}), 250);
                return () => {active = false;clearTimeout(timer);};
            }, [search,manual,series]);
            useEffect(() => {
                let active = true;setSelected(null);
                if (manual && entityId) wp.apiFetch({path:route + '/' + entityId + (series ? '?_fields=id,name' : '?_fields=id,title,status')}).then(row => {if (active) setSelected(row);}).catch(() => {if (active) setError('The selected ' + entityLabel.toLowerCase() + ' is unavailable.');});
                return () => {active=false;};
            },[entityId,manual,series]);
            const books = [...choices]; if (selected && !books.some(b => b.id === selected.id)) books.push(selected);
            const changeRegion = (index, patch) => setAttributes({regions: regions.map((r,i) => i === index ? {...r,...patch} : r)});
            const move = (index, offset) => { const next=[...regions]; [next[index],next[index+offset]]=[next[index+offset],next[index]];setAttributes({regions:next}); };
            const panel = (row,index) => {
                const r={...defaults(),...row};
                const update = patch => changeRegion(index,patch);
                return el(PanelBody,{key:r.id,title:(index+1) + '. ' + (r.title || 'Coverage region'),initialOpen:index===0},
                    el(TextControl,{label:'Region title / tab label',value:r.title,onChange:title=>update({title})}),
                    el(ToggleControl,{label:'Enable region',checked:r.enabled,onChange:enabled=>update({enabled})}),
                    el(SelectControl,{label:'Coverage type',value:r.type,options:types,onChange:type=>update({type})}),
                    el(ToggleControl,{label:'Featured entries only',checked:r.featured,onChange:featured=>update({featured})}),
                    el(RangeControl,{label:'Maximum entries',value:r.limit,min:1,max:100,onChange:limit=>update({limit:limit||1})}),
                    el(BaseControl,{label:'Layout'},el('div',{style:{display:'grid',gridTemplateColumns:'1fr 1fr',gap:'8px'}},...layouts.map(([layout,label,sketch])=>el(Button,{key:layout,variant:r.layout===layout?'primary':'secondary','aria-pressed':r.layout===layout,onClick:()=>update({layout}),style:{height:'auto',padding:'12px 6px',display:'flex',flexDirection:'column',gap:'6px'}},el('span',{'aria-hidden':true},sketch),el('span',{},label))))),
                    r.layout==='cards' && el(RangeControl,{label:'Desktop columns',value:r.columns,min:1,max:4,onChange:columns=>update({columns:columns||1}),help:'Columns reduce on tablets and phones.'}),
                    el(SelectControl,{label:'Content width',value:r.width,options:[{value:'main',label:'Standard'},{value:'wide',label:'Wide'},{value:'full',label:'Full'}],onChange:width=>update({width})}),
                    el(SelectControl,{label:'Heading alignment',value:r.headingAlign,options:alignments,onChange:headingAlign=>update({headingAlign})}),
                    el(SelectControl,{label:'Text alignment',value:r.textAlign,options:alignments,onChange:textAlign=>update({textAlign})}),
                    ...[['showHeading','Show region heading'],['showTitles','Show entry titles'],['showSource','Show source links'],['showDate','Show coverage dates']].map(([key,label])=>el(ToggleControl,{key,label,checked:r[key],onChange:value=>update({[key]:value})})),
                    el('p',{},'Attribution is always shown when supplied. Title-only entries retain their title. Quotes keep their complete original wording.'),
                    el(Colors,{value:r,change:update,help:'Blank inherits block and site colors.'}),
                    el(ButtonGroup,{},el(Button,{disabled:index===0,onClick:()=>move(index,-1)},'Move up'),el(Button,{disabled:index===regions.length-1,onClick:()=>move(index,1)},'Move down')),
                    el(Button,{variant:'secondary',disabled:regions.length>=32,onClick:()=>{const next=[...regions];next.splice(index+1,0,{...r,id:newId(),title:(r.title||'Coverage')+' copy'});setAttributes({regions:next});}},'Duplicate'),
                    el(Button,{isDestructive:true,onClick:()=>setAttributes({regions:regions.filter((_,i)=>i!==index)})},'Remove region'));
            };
            return el(Fragment,{},el(InspectorControls,{},
                el(PanelBody,{title:'Source & navigation'},
                    el(SelectControl,{label:'Coverage belongs to',value:a.sourceKind||'book',options:[{value:'book',label:'Book'},{value:'series',label:'Series'}],onChange:sourceKind=>{setChoices([]);setSelected(null);setSearch('');setAttributes({sourceKind});}}),
                    el(SelectControl,{label:entityLabel + ' source',value:a.placement,options:[{value:'auto',label:'Automatic · current ' + entityLabel},{value:'manual',label:'Choose a ' + entityLabel}],onChange:placement=>setAttributes({placement})}),
                    manual && el(Fragment,{},el(TextControl,{label:'Find a ' + entityLabel,value:search,onChange:setSearch}),el(SelectControl,{label:entityLabel,value:String(entityId||0),options:[{value:'0',label:'Choose a ' + entityLabel + '…'},...books.map(b=>({value:String(b.id),label:decode(series ? b.name : b.title?.rendered)}))],onChange:id=>setAttributes({[series?'seriesId':'bookId']:Number(id)})})),
                    el('p',{},'Automatic Book follows a Book page or query loop. Automatic Series follows the current Series archive. Choose a named source for another page or a template preview.'),
                    el(SelectControl,{label:'Navigation',value:a.display,options:[{value:'sections',label:'Stacked regions'},{value:'tabs',label:'Tabbed regions'}],onChange:display=>setAttributes({display})}),
                    a.display==='tabs' && el(SelectControl,{label:'Initial region',value:a.initialRegion,options:[{value:'',label:'First available region'},...regions.filter(r=>r.enabled!==false).map(r=>({value:r.id,label:r.title||'Coverage'}))],onChange:initialRegion=>setAttributes({initialRegion})}),
                    el('p',{},'Content comes from Book or Series Marketing → Coverage. Only public entries appear; individual Book reviews are never automatically promoted to Series praise. Empty regions disappear.')),
                ...regions.map(panel),
                el(PanelBody,{title:'Add region',initialOpen:true},el(Button,{variant:'secondary',disabled:regions.length>=32,onClick:()=>setAttributes({regions:[...regions,{...defaults(),id:newId()}]})},'Add coverage region')),
                el(PanelBody,{title:'Block colors',initialOpen:false},el(Colors,{value:a,change:setAttributes,help:'Blank inherits site colors.'}))),
                el('div',useBlockProps({ref:preview}),error&&el(Notice,{status:'warning',isDismissible:false},error),
                    (!manual && currentType!=='book') || (manual && !entityId) ? el(Notice,{status:'info',isDismissible:false},'Reviews & Coverage · Choose a Book or Series by name in block settings to preview, or use Automatic in its matching layout.') : el(wp.serverSideRender,{block:'modfarm/reviews-coverage',attributes:a,urlQueryArgs:currentId?{post_id:currentId}:{},EmptyResponsePlaceholder:()=>el('p',{},'No public coverage matches these regions. Add entries in the matching Marketing tab, set their visibility to Public, and check your filters.')})));
        },
        save(){return null;}
    });
})(window.wp);

