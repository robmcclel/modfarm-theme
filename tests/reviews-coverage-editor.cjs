const fs=require('node:fs');const vm=require('node:vm');const assert=require('node:assert/strict');
const path=require('node:path');
const metadata=JSON.parse(fs.readFileSync(path.join(__dirname,'../modfarm-theme/modfarm-theme/blocks/reviews-coverage/block.json'),'utf8'));
const attrs=Object.fromEntries(Object.entries(metadata.attributes).map(([key,v])=>[key,v.default]));let spec;
const components=Object.fromEntries(['PanelBody','SelectControl','TextControl','ToggleControl','RangeControl','Button','ColorPalette','BaseControl','Notice','ButtonGroup'].map(x=>[x,x]));
const wp={blocks:{registerBlockType(name,settings){assert.equal(name,metadata.name);spec=settings;}},
    element:{createElement:(type,props,...children)=>({type,props:props||{},children:children.flat(Infinity)}),Fragment:'Fragment',useState:initial=>[initial,()=>{}],useEffect:()=>{},useRef:()=>({current:null})},
    blockEditor:{InspectorControls:'InspectorControls',useBlockProps:props=>props},components,
    data:{useSelect:fn=>fn(()=>({getCurrentPostId:()=>10,getCurrentPostType:()=> 'book'}))},serverSideRender:'ServerSideRender'};
vm.runInNewContext(fs.readFileSync(path.join(__dirname,'../modfarm-theme/modfarm-theme/blocks/reviews-coverage/index.js'),'utf8'),{window:{wp,crypto:{randomUUID:()=>String(Math.random()).slice(2)}},DOMParser:class{},console});
const render=()=>spec.edit({attributes:attrs,setAttributes:patch=>Object.assign(attrs,patch),context:{postId:10,postType:'book'}});
function nodes(tree,result=[]){if(tree&&typeof tree==='object'){result.push(tree);for(const child of tree.children||[])nodes(child,result);}return result;}
const button=(tree,label,index=0)=>nodes(tree).filter(n=>n.type==='Button'&&n.children.includes(label))[index];
const control=(tree,label,index=0)=>nodes(tree).filter(n=>n.props.label===label)[index];
let tree=render();assert.equal(nodes(tree).find(n=>n.type==='ServerSideRender').props.urlQueryArgs.post_id,10);
control(tree,'Region title / tab label').props.onChange('Author endorsements');
tree=render();control(tree,'Coverage type').props.onChange('author-endorsement');
tree=render();control(tree,'Heading alignment').props.onChange('center');
const before=JSON.stringify(attrs.regions);
tree=render();control(tree,'Navigation').props.onChange('tabs');assert.equal(JSON.stringify(attrs.regions),before,'Navigation reset regions');
tree=render();button(tree,'Duplicate').props.onClick();assert.equal(attrs.regions.length,2);assert.notEqual(attrs.regions[0].id,attrs.regions[1].id);assert.equal(attrs.regions[1].type,'author-endorsement');
tree=render();control(tree,'Region title / tab label',1).props.onChange('Second');
tree=render();button(tree,'Move up',1).props.onClick();assert.equal(attrs.regions[0].title,'Second');
tree=render();button(tree,'Remove region',0).props.onClick();assert.equal(attrs.regions.length,1);
tree=render();button(tree,'Add coverage region').props.onClick();assert.equal(attrs.regions.length,2);
tree=render();control(tree,'Book source').props.onChange('manual');assert.equal(attrs.placement,'manual');
tree=render();control(tree,'Coverage belongs to').props.onChange('series');assert.equal(attrs.sourceKind,'series');
tree=render();control(tree,'Series').props.onChange('20');assert.equal(attrs.seriesId,20);
assert.equal(spec.save(),null);assert.equal(metadata.style,metadata.editorStyle);
console.log('Coverage editor region controls and navigation preservation: passed');

