/* A deliberately small shared composer for structured, catalog-aware ModFarm blocks.
 * The consuming block defines region names, supported element types and element fields.
 * No freeform block nesting, page-builder controls or data duplication.
 */
(function(wp) {
  'use strict';
  const {createElement: el, useState} = wp.element;
  const {Button, SelectControl} = wp.components;
  const entries = Object.entries;
  function change(regions, region, index, patch) {
    return {...regions, [region]:(regions[region]||[]).map((item,i)=>i===index?{...item,...patch}:item)};
  }
  function move(regions, region, index, dest, offset=0) {
    const list = [...(regions[region]||[])];
    if (index<0 || index>=list.length) return regions;
    if (region===dest) {
      const target=index+offset;
      if (target<0 || target>=list.length) return regions;
      [list[index],list[target]]=[list[target],list[index]];
      return {...regions,[region]:list};
    }
    const [item]=list.splice(index,1);
    return {...regions,[region]:list,[dest]:[...(regions[dest]||[]),item]};
  }
  function Region({name,label,regionLabels,regions,onChange,elements,renderFields,renderStyle}) {
    const [add,setAdd]=useState('');
    const items=regions[name]||[];
    const [expanded,setExpanded]=useState(-1);
    const up=(i,d)=>{ onChange(move(regions,name,i,name,d));setExpanded(i+d); };
    return el('div',{className:'mf-composer-region'},
      el('h3',null,label), renderStyle && renderStyle(name),
      items.map((item,i)=>{
        const definition=elements[item.type];
        if(!definition) return null;
        const fields={...definition.defaults,...item};
        return el('div',{className:'mf-composer-item',key:i},
          el('div',{className:'mf-composer-toolbar'},
            el(Button,{variant:'tertiary',onClick:()=>setExpanded(expanded===i?-1:i),'aria-expanded':expanded===i},definition.label+(expanded===i?' ▾':' ▸')),
            el(Button,{size:'small',icon:'arrow-up-alt2',label:'Move '+definition.label+' up',disabled:i===0,onClick:()=>up(i,-1)}),
            el(Button,{size:'small',icon:'arrow-down-alt2',label:'Move '+definition.label+' down',disabled:i===items.length-1,onClick:()=>up(i,1)}),
            el(Button,{size:'small',icon:'no-alt',label:'Remove '+definition.label,isDestructive:true,onClick:()=>{onChange({...regions,[name]:items.filter((_,n)=>i!==n)});setExpanded(-1);}})),
          expanded===i && el('div',{className:'mf-composer-fields'},
            renderFields(fields,patch=>onChange(change(regions,name,i,patch))),
            el(SelectControl,{label:'Move to region',value:name,options:entries(regionLabels).map(([value,label])=>({value,label})),onChange:dest=>{if(dest!==name){onChange(move(regions,name,i,dest));setExpanded(-1);}}})));
      }),
      el('div',{className:'mf-composer-add'},el(SelectControl,{label:'Add element',value:add,options:[{value:'',label:'Choose an element'},...entries(elements).map(([value,o])=>({value,label:o.label}))],onChange:setAdd}),
        el(Button,{variant:'secondary',disabled:!elements[add]||items.length>=16,onClick:()=>{onChange({...regions,[name]:[...items,{type:add,...elements[add].defaults}]});setExpanded(items.length);setAdd('');}},'Add')));
  }
  function Composer(props) {
    return el('div',{className:'mf-composer'},entries(props.regionLabels).map(([name,label])=>el(Region,{...props,name,label,key:name})));
  }
  window.ModFarmCompositeRegions={Composer,change,move};
})(window.wp);
