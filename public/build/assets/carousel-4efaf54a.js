<<<<<<<< HEAD:public/build/assets/carousel-4efaf54a.js
import{L as I}from"./main-6038df3c.js";import{P as x}from"./page-header-97d52633.js";import{_ as y,p as b,r,i as w,w as s,o as k,a as e,d as o,b as l}from"../js/app2.js";import"./prism-ca2db7c1.js";import{s as S}from"./img-1-5200fc1e.js";import{s as V}from"./img-2-db9926ac.js";import{s as T}from"./img-3-28695967.js";import{s as U}from"./img-4-d61a7ce1.js";import{s as C}from"./img-5-c5dbc7c6.js";import{s as L}from"./img-6-ce8d3923.js";import{s as P}from"./img-7-3499a9f5.js";import{s as H}from"./img-8-2a9d91dd.js";import{s as D}from"./img-9-446346e0.js";import{s as W}from"./img-10-9eee1a64.js";import{s as B}from"./img-11-72f80ec7.js";import"./index-0b9ef894.js";import"./avatar-5-a0b2da24.js";const M={data(){return{Img1:S,Img2:V,Img3:T,Img4:U,Img5:C,Img6:L,Img7:P,Img8:H,Img9:D,Img10:W,Img11:B,title:"Carousel",items:[{text:"Base UI",href:"/"},{text:"Carousel",active:!0}],controlSlide:b(0),indicatorSlide:b(0),captionSlide:b(0),crossfadeSlide:b(0),intervalSlide:b(0),touchSlide:b(0),darkSlide:b(0)}},components:{Layout:I,PageHeader:x}},A=l("p",{class:"text-muted"},[o("Use"),l("code",null," slide"),o(" class to set carousel with slides. Note the presence of the "),l("code",null,"d-block"),o(" and "),l("code",null,"w-100"),o(" class on carousel images to prevent browser default image alignment. ")],-1),G=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),N=l("pre",{class:"language-markup"},[o(""),l("code",null,`<!-- Slides Only -->
========
import{L as I}from"./main-1e5cb727.js";import{P as x}from"./page-header-f500f0b1.js";import{_ as y,m as b,r,e as w,w as s,o as k,a as e,d as o,b as l}from"../js/app2.js";import"./prism-4142ed99.js";import{s as S}from"./img-1-5200fc1e.js";import{s as V}from"./img-2-db9926ac.js";import{s as T}from"./img-3-28695967.js";import{s as U}from"./img-4-d61a7ce1.js";import{s as C}from"./img-5-c5dbc7c6.js";import{s as L}from"./img-6-ce8d3923.js";import{s as P}from"./img-7-3499a9f5.js";import{s as H}from"./img-8-2a9d91dd.js";import{s as D}from"./img-9-446346e0.js";import{s as W}from"./img-10-9eee1a64.js";import{s as B}from"./img-11-72f80ec7.js";import"./index-d8754a1a.js";import"./avatar-5-18a38c58.js";const M={data(){return{Img1:S,Img2:V,Img3:T,Img4:U,Img5:C,Img6:L,Img7:P,Img8:H,Img9:D,Img10:W,Img11:B,title:"Carousel",items:[{text:"Base UI",href:"/"},{text:"Carousel",active:!0}],controlSlide:b(0),indicatorSlide:b(0),captionSlide:b(0),crossfadeSlide:b(0),intervalSlide:b(0),touchSlide:b(0),darkSlide:b(0)}},components:{Layout:I,PageHeader:x}},A=l("p",{class:"text-muted"},[o("Use"),l("code",null," slide"),o(" class to set carousel with slides. Note the presence of the "),l("code",null,"d-block"),o(" and "),l("code",null,"w-100"),o(" class on carousel images to prevent browser default image alignment. ")],-1),G=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),N=l("pre",{class:"language-markup"},[o(""),l("code",null,`<!-- Slides Only -->
>>>>>>>> 69dafff0be88d0d2d522918d1be04f4ab9621a5e:public/build/assets/carousel-256f30e7.js
  <b-carousel :interval="3000" class="carousel slide">
    <b-carousel-slide active :img-src="Img1" />
    <b-carousel-slide :img-src="Img2" />
    <b-carousel-slide :img-src="Img3" />
  </b-carousel>
`)],-1),j=l("p",{class:"text-muted"},[o("Use "),l("code",null,"carousel-control-prev"),o(" and "),l("code",null,"carousel-control-next"),o(" class with <button> or <b-link> tag element to show carousel with control navigation.")],-1),q=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),O=l("pre",{class:"language-markup"},[o(""),l("code",null,`<!-- With Controls -->
  <b-carousel class="carousel slide" :interval="2000" controls>
    <b-carousel-slide active :img-src="Img4" />
    <b-carousel-slide :img-src="Img5" />
    <b-carousel-slide :img-src="Img6" />
  </b-carousel>
`)],-1),Y=l("p",{class:"text-muted"},[o("Use "),l("code",null,"carousel-indicators"),o(" class with <ol> element to show carousel with indicators.")],-1),z=l("h5",{class:"flex-grow-1 fs-xs text-muted mb-0"},"HTML Preview",-1),E={class:"flex-shrink-0"},F=l("i",{class:"bi bi-clipboard"},null,-1),J=l("pre",{class:"language-markup"},[o(""),l("code",null,`<!-- With Indicators -->
  <b-carousel class="carousel slide" :interval="2000" controls indicators>
    <b-carousel-slide active :img-src="Img3" />
    <b-carousel-slide :img-src="Img2" />
    <b-carousel-slide :img-src="Img1" />
  </b-carousel>
`)],-1),K=l("p",{class:"text-muted"},[o("Use "),l("code",null,"carousel-caption"),o(" class to add captions to the carousel.")],-1),Q=l("h5",{class:"text-white"},"Sunrise above a beach",-1),R=l("p",{class:"text-white-50"}," You've probably heard that opposites attract. The same is true for fonts. Don't be afraid to combine font styles that are different but complementary. ",-1),X=l("h5",{class:"text-white"},"Working from home little spot",-1),Z=l("p",{class:"text-white-50"}," Consistency piques people’s interest is that it has become more and more popular over the years, which is excellent. ",-1),$=l("h5",{class:"text-white"}," Dramatic clouds at the Golden Gate Bridge ",-1),ee=l("p",{class:"text-white-50"}," Increase or decrease the letter spacing depending on the situation and try, try again until it looks right, and each letter. ",-1),se=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),le=l("pre",{class:"language-markup",style:{height:"310px"}},[o("                            "),l("code",null,`<!-- With Captions -->
  <b-carousel class="carousel slide" :interval="2000" controls indicators>
    <b-carousel-slide active :img-src="Img7">
      <h5 class="text-white">Sunrise above a beach</h5>
      <p class="text-white-50">
        You've probably heard that opposites attract. The same
        is true for fonts. Don't be afraid to combine font
        styles that are different but complementary.
      </p>
    </b-carousel-slide>
    <b-carousel-slide :img-src="Img2">
      <h5 class="text-white">Working from home little spot</h5>
      <p class="text-white-50">
        Consistency piques people’s interest is that it has
        become more and more popular over the years, which is
        excellent.
      </p>
    </b-carousel-slide>
    <b-carousel-slide :img-src="Img9">
      <h5 class="text-white">
        Dramatic clouds at the Golden Gate Bridge
      </h5>
      <p class="text-white-50">
        Increase or decrease the letter spacing depending on the
        situation and try, try again until it looks right, and
        each letter.
      </p>
    </b-carousel-slide>
  </b-carousel>
`)],-1),te=l("p",{class:"text-muted"},[o("Use "),l("code",null,"carousel-fade"),o(" class to the carousel to animate slides with a fade transition instead of a slide.")],-1),oe=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),ae=l("pre",{class:"language-markup",style:{height:"330px"}},[l("code",null,`<!-- With Crossfade Animation -->
<b-carousel class="carousel slide carousel-fade" controls indicators>
  <b-carousel-slide active :img-src="Img1" />
  <b-carousel-slide :img-src="Img2" />
  <b-carousel-slide :img-src="Img3" />
</b-carousel>
`)],-1),ne=l("p",{class:"text-muted"},[o("Use "),l("code",null,'data-bs-interval=" "'),o(" to a carousel-item to change the amount of time to delay between automatically cycling to the next item.")],-1),ie=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),ce=l("pre",{class:"language-markup",style:{height:"310px"}},[l("code",null,`<!-- Individual Slide -->
<b-carousel class="carousel slide" :interval="10000" controls>
  <b-carousel-slide active :img-src="Img1" />
  <b-carousel-slide :img-src="Img11" />
  <b-carousel-slide :img-src="Img10" />
</b-carousel>`)],-1),re=l("p",{class:"text-muted"},[o("Carousels support swiping left/right on touchscreen devices to move between slides. This can be disabled using the "),l("code",null,"data-bs-touch"),o(" attribute. The example below also does not include the "),l("code",null,"data-bs-ride attribute"),o(" and has "),l("code",null,'data-bs-interval="false"'),o(" so it doesn’t autoplay. ")],-1),de=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),ue=l("pre",{class:"language-markup",style:{height:"310px"}},[o(""),l("code",null,` <!-- Disable Touch Swiping -->
<b-carousel class="carousel slide" :interval="2000" controls no-touch="true">
    <b-carousel-slide active :img-src="Img9" />
    <b-carousel-slide :img-src="Img8" />
    <b-carousel-slide :img-src="Img7" />
</b-carousel>`)],-1),me=l("p",{class:"text-muted"},[o("Use "),l("code",null,"carousel-dark"),o(" class to the carousel for darker controls, indicators, and captions.")],-1),ge=l("div",{class:"carousel-caption d-none d-md-block"},[l("h5",null,"Drawing a sketch"),l("p",null," Too much or too little spacing, as in the example below, can make things unpleasant for the reader. ")],-1),he=l("div",{class:"carousel-caption d-none d-md-block"},[l("h5",null,"Blue clock on a pastel background"),l("p",null," In some designs, you might adjust your tracking to create a certain artistic effect asked them what graphic design tips they live. ")],-1),be=l("div",{class:"carousel-caption d-none d-md-block"},[l("h5",null,"Working at a coffee shop"),l("p",null," A wonderful serenity has taken possession of my entire soul, like these sweet mornings of spring. ")],-1),_e=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),pe=l("pre",{class:"language-markup",style:{height:"350px"}},[o(""),l("code",null,`<!-- Dark Variant -->
    <b-carousel class="carousel slide carousel-dark" :interval="10000" controls>
    <b-carousel-slide active :img-src="Img4">
      <div class="carousel-caption d-none d-md-block">
        <h5>Drawing a sketch</h5>
        <p>
          Too much or too little spacing, as in the example below,
          can make things unpleasant for the reader.
        </p>
      </div>
    </b-carousel-slide>
    <b-carousel-slide :img-src="Img5">
      <div class="carousel-caption d-none d-md-block">
        <h5>Blue clock on a pastel background</h5>
        <p>
          In some designs, you might adjust your tracking to
          create a certain artistic effect asked them what graphic
          design tips they live.
        </p>
      </div>
    </b-carousel-slide>
    <b-carousel-slide :img-src="Img6">
      <div class="carousel-caption d-none d-md-block">
        <h5>Working at a coffee shop</h5>
        <p>
          A wonderful serenity has taken possession of my entire
          soul, like these sweet mornings of spring.
        </p>
      </div>
    </b-carousel-slide>
  </b-carousel>`)],-1);function fe(ve,i,Ie,xe,t,ye){const p=r("PageHeader"),d=r("b-card-title"),u=r("b-card-header"),a=r("b-carousel-slide"),m=r("b-carousel"),n=r("b-card-body"),g=r("b-card"),h=r("b-col"),_=r("b-row"),f=r("b-link"),v=r("Layout");return k(),w(v,null,{default:s(()=>[e(p,{title:t.title,items:t.items},null,8,["title","items"]),e(_,null,{default:s(()=>[e(h,{xl:"6"},{default:s(()=>[e(g,{"no-body":""},{default:s(()=>[e(u,null,{default:s(()=>[e(d,{class:"mb-0"},{default:s(()=>[o("Slides Only")]),_:1})]),_:1}),e(n,null,{default:s(()=>[A,e(m,{interval:2e3,class:"carousel slide"},{default:s(()=>[e(a,{active:"","img-src":t.Img1},null,8,["img-src"]),e(a,{"img-src":t.Img2},null,8,["img-src"]),e(a,{"img-src":t.Img3},null,8,["img-src"])]),_:1})]),_:1}),e(n,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:s(()=>[G]),_:1}),e(n,null,{default:s(()=>[N]),_:1})]),_:1})]),_:1}),e(h,{xl:"6"},{default:s(()=>[e(g,{"no-body":""},{default:s(()=>[e(u,null,{default:s(()=>[e(d,{class:"mb-0"},{default:s(()=>[o("With Controls")]),_:1})]),_:1}),e(n,null,{default:s(()=>[j,e(m,{class:"carousel slide",interval:2e3,modelValue:t.controlSlide,"onUpdate:modelValue":i[0]||(i[0]=c=>t.controlSlide=c),controls:""},{default:s(()=>[e(a,{active:"","img-src":t.Img4},null,8,["img-src"]),e(a,{"img-src":t.Img5},null,8,["img-src"]),e(a,{"img-src":t.Img6},null,8,["img-src"])]),_:1},8,["modelValue"])]),_:1}),e(n,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:s(()=>[q]),_:1}),e(n,null,{default:s(()=>[O]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:s(()=>[e(h,{xl:"6"},{default:s(()=>[e(g,{"no-body":""},{default:s(()=>[e(u,null,{default:s(()=>[e(d,{class:"mb-0"},{default:s(()=>[o("with Indicators")]),_:1})]),_:1}),e(n,null,{default:s(()=>[Y,e(m,{class:"carousel slide",interval:2e3,modelValue:t.indicatorSlide,"onUpdate:modelValue":i[1]||(i[1]=c=>t.indicatorSlide=c),controls:"",indicators:""},{default:s(()=>[e(a,{active:"","img-src":t.Img3},null,8,["img-src"]),e(a,{"img-src":t.Img2},null,8,["img-src"]),e(a,{"img-src":t.Img1},null,8,["img-src"])]),_:1},8,["modelValue"])]),_:1}),e(n,{class:"bg-light border-bottom border-top bg-opacity-25 d-flex align-items-center"},{default:s(()=>[z,l("div",E,[e(f,{href:"#!"},{default:s(()=>[F]),_:1})])]),_:1}),e(n,null,{default:s(()=>[J]),_:1})]),_:1})]),_:1}),e(h,{xl:"6"},{default:s(()=>[e(g,{"no-body":""},{default:s(()=>[e(u,null,{default:s(()=>[e(d,{class:"mb-0"},{default:s(()=>[o("with Captions")]),_:1})]),_:1}),e(n,null,{default:s(()=>[K,e(m,{class:"carousel slide",interval:2e3,modelValue:t.captionSlide,"onUpdate:modelValue":i[2]||(i[2]=c=>t.captionSlide=c),controls:"",indicators:""},{default:s(()=>[e(a,{active:"","img-src":t.Img7},{default:s(()=>[Q,R]),_:1},8,["img-src"]),e(a,{"img-src":t.Img2},{default:s(()=>[X,Z]),_:1},8,["img-src"]),e(a,{"img-src":t.Img9},{default:s(()=>[$,ee]),_:1},8,["img-src"])]),_:1},8,["modelValue"])]),_:1}),e(n,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:s(()=>[se]),_:1}),e(n,null,{default:s(()=>[le]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:s(()=>[e(h,{xl:"6"},{default:s(()=>[e(g,{"no-body":""},{default:s(()=>[e(u,null,{default:s(()=>[e(d,{class:"mb-0"},{default:s(()=>[o("Crossfade Animation")]),_:1})]),_:1}),e(n,null,{default:s(()=>[te,e(m,{class:"carousel slide carousel-fade",modelValue:t.crossfadeSlide,"onUpdate:modelValue":i[3]||(i[3]=c=>t.crossfadeSlide=c),controls:"",indicators:""},{default:s(()=>[e(a,{active:"","img-src":t.Img1},null,8,["img-src"]),e(a,{"img-src":t.Img2},null,8,["img-src"]),e(a,{"img-src":t.Img3},null,8,["img-src"])]),_:1},8,["modelValue"])]),_:1}),e(n,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:s(()=>[oe]),_:1}),e(n,null,{default:s(()=>[ae]),_:1})]),_:1})]),_:1}),e(h,{xl:"6"},{default:s(()=>[e(g,{"no-body":""},{default:s(()=>[e(u,null,{default:s(()=>[e(d,{class:"mb-0"},{default:s(()=>[o("Individual carousel-item Interval")]),_:1})]),_:1}),e(n,null,{default:s(()=>[ne,e(m,{class:"carousel slide",interval:1e4,modelValue:t.intervalSlide,"onUpdate:modelValue":i[4]||(i[4]=c=>t.intervalSlide=c),controls:""},{default:s(()=>[e(a,{active:"","img-src":t.Img1},null,8,["img-src"]),e(a,{"img-src":t.Img11},null,8,["img-src"]),e(a,{"img-src":t.Img10},null,8,["img-src"])]),_:1},8,["modelValue"])]),_:1}),e(n,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:s(()=>[ie]),_:1}),e(n,null,{default:s(()=>[ce]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:s(()=>[e(h,{xl:"6"},{default:s(()=>[e(g,{"no-body":""},{default:s(()=>[e(u,null,{default:s(()=>[e(d,{class:"mb-0"},{default:s(()=>[o("Disable Touch Swiping")]),_:1})]),_:1}),e(n,null,{default:s(()=>[re,e(m,{class:"carousel slide",interval:2e3,modelValue:t.touchSlide,"onUpdate:modelValue":i[5]||(i[5]=c=>t.touchSlide=c),controls:"","no-touch":"true"},{default:s(()=>[e(a,{active:"","img-src":t.Img9},null,8,["img-src"]),e(a,{"img-src":t.Img8},null,8,["img-src"]),e(a,{"img-src":t.Img7},null,8,["img-src"])]),_:1},8,["modelValue"])]),_:1}),e(n,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:s(()=>[de]),_:1}),e(n,null,{default:s(()=>[ue]),_:1})]),_:1})]),_:1}),e(h,{xl:"6"},{default:s(()=>[e(g,{"no-body":""},{default:s(()=>[e(u,null,{default:s(()=>[e(d,{class:"mb-0"},{default:s(()=>[o("Dark Variant")]),_:1})]),_:1}),e(n,null,{default:s(()=>[me,e(m,{class:"carousel slide carousel-dark",interval:1e4,modelValue:t.darkSlide,"onUpdate:modelValue":i[6]||(i[6]=c=>t.darkSlide=c),controls:""},{default:s(()=>[e(a,{active:"","img-src":t.Img4},{default:s(()=>[ge]),_:1},8,["img-src"]),e(a,{"img-src":t.Img5},{default:s(()=>[he]),_:1},8,["img-src"]),e(a,{"img-src":t.Img6},{default:s(()=>[be]),_:1},8,["img-src"])]),_:1},8,["modelValue"])]),_:1}),e(n,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:s(()=>[_e]),_:1}),e(n,null,{default:s(()=>[pe]),_:1})]),_:1})]),_:1})]),_:1})]),_:1})}const je=y(M,[["render",fe]]);export{je as default};
