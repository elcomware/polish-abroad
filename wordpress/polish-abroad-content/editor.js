(function (wp) {
  const el = wp.element.createElement;
  const { useSelect } = wp.data;
  const { InspectorControls, useBlockProps } = wp.blockEditor;
  const { PanelBody, RangeControl, SelectControl, Placeholder, Spinner } = wp.components;
  ['news','events'].forEach(function(kind) {
    wp.blocks.registerBlockType('polish-abroad/'+kind, {
      apiVersion:3,
      title:kind==='news'?'Polish Abroad: latest news':'Polish Abroad: upcoming events',
      icon:kind==='news'?'admin-post':'calendar-alt',
      category:'widgets',
      attributes:{limit:{type:'number',default:3},language:{type:'string',default:''}},
      supports:{html:false},
      edit:function(props) {
        const lang = props.attributes.language;
        const records = useSelect(function(select) {
          const meta=select('core/editor').getEditedPostAttribute('meta')||{};
          return select('core').getEntityRecords('postType',kind==='events'?'pa_event':'post',{
            per_page:props.attributes.limit||3,status:'publish',ecs_language:lang||meta._pa_demo_language||'en',
          });
        },[props.attributes.limit,lang]);
        return el('div',useBlockProps(),
          el(InspectorControls,{},el(PanelBody,{title:'Display'},
            el(RangeControl,{label:'Items',min:1,max:12,value:props.attributes.limit,onChange:function(v){props.setAttributes({limit:v});}}),
            el(SelectControl,{label:'Language',value:lang,options:[{label:'Page language',value:''},{label:'English',value:'en'},{label:'Polski',value:'pl'}],onChange:function(v){props.setAttributes({language:v});}})
          )),
          el(Placeholder,{icon:kind==='news'?'admin-post':'calendar-alt',label:kind==='news'?'Latest news':'Upcoming events'},
            el('p',{},'This block updates from native '+(kind==='news'?'Posts':'Events')+'. The website filters by page language'+(kind==='events'?' and lists future events by date.':'.')),
            records===null?el(Spinner):el('ul',{},(records||[]).map(function(record){return el('li',{key:record.id},wp.htmlEntities?wp.htmlEntities.decodeEntities(record.title.rendered):record.title.rendered);})),
            records&&records.length===0?el('p',{},'No published items in this language yet.'):null
          )
        );
      },
      save:function(){return null;}
    });
  });
  wp.blocks.registerBlockType('polish-abroad/event-details',{
    apiVersion:3,title:'Polish Abroad: event details',icon:'calendar',category:'widgets',supports:{html:false},
    edit:function(){return el('div',useBlockProps(),el(Placeholder,{label:'Event date and venue'},el('p',{},'Edit the event date and venue in the Event date and venue panel below the editor.')));},
    save:function(){return null;}
  });
  wp.blocks.registerBlockType('polish-abroad/language-switch',{
    apiVersion:3,title:'Polish Abroad: language link',icon:'translation',category:'theme',supports:{html:false},
    edit:function(){return el('div',useBlockProps(),el(Placeholder,{label:'English / Polski'},el('p',{},'Links to the exact published language counterpart of the current page.')));},
    save:function(){return null;}
  });
})(window.wp);
