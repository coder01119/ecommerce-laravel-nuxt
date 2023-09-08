<<<<<<<< HEAD:public/build/assets/general-9d483eb3.js
import{L as S}from"./main-6038df3c.js";import{P as V}from"./page-header-97d52633.js";import{_ as L,p as v,r as d,ab as C,i as c,w as t,o as g,a as e,d as l,b as n,f as h}from"../js/app2.js";import"./prism-ca2db7c1.js";import"./index-0b9ef894.js";import"./avatar-5-a0b2da24.js";const U={data(){return{title:"General",items:[{text:"Base UI",href:"/"},{text:"General",active:!0}],ex1CurrentPage:v(2),ex1PerPage:v(3),ex1Rows:v(9),ex1CurrentPage1:v(2),ex1PerPage1:v(3),ex1Rows1:v(9),ex1CurrentPage2:v(2),ex1PerPage2:v(3),ex1Rows2:v(15),ex1CurrentPage3:v(2),ex1PerPage3:v(3),ex1Rows3:v(15)}},components:{Layout:S,PageHeader:V}},H=n("p",{class:"text-muted"},"Popovers example are available with follwing options , Directions are mirrored when using Bootstrap in RTL.",-1),R={class:"hstack flex-wrap gap-2"},N=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),B=n("pre",{class:"language-markup",style:{height:"250px"}},[n("code",null,`<div class="hstack flex-wrap gap-2">
========
import{L as S}from"./main-1e5cb727.js";import{P as V}from"./page-header-f500f0b1.js";import{_ as L,m as v,r as d,l as C,e as c,w as t,o as g,a as e,d as l,b as n,f as h}from"../js/app2.js";import"./prism-4142ed99.js";import"./index-d8754a1a.js";import"./avatar-5-18a38c58.js";const U={data(){return{title:"General",items:[{text:"Base UI",href:"/"},{text:"General",active:!0}],ex1CurrentPage:v(2),ex1PerPage:v(3),ex1Rows:v(9),ex1CurrentPage1:v(2),ex1PerPage1:v(3),ex1Rows1:v(9),ex1CurrentPage2:v(2),ex1PerPage2:v(3),ex1Rows2:v(15),ex1CurrentPage3:v(2),ex1PerPage3:v(3),ex1Rows3:v(15)}},components:{Layout:S,PageHeader:V}},H=n("p",{class:"text-muted"},"Popovers example are available with follwing options , Directions are mirrored when using Bootstrap in RTL.",-1),R={class:"hstack flex-wrap gap-2"},N=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),B=n("pre",{class:"language-markup",style:{height:"250px"}},[n("code",null,`<div class="hstack flex-wrap gap-2">
>>>>>>>> 69dafff0be88d0d2d522918d1be04f4ab9621a5e:public/build/assets/general-54010d6e.js
<b-button type="button" variant="light" v-b-popover.click.top="‘Vivamus sagittis lacus vel augue laoreet rutrum faucibus.’" title="Top Popover">
    Popover on top
</b-button>

<b-button type="button" variant="light" v-b-popover.click.right="‘Vivamus sagittis lacus vel augue laoreet rutrum faucibus.’" title="Right Popover">
    Popover on right
</b-button>

<b-button type="button" variant="light" v-b-popover.click.bottom="‘Vivamus sagittis lacus vel augue laoreet rutrum faucibus.’" title="Bottom Popover">
    Popover on bottom
</b-button>

<b-button type="button" variant="light" v-b-popover.click.left="‘Vivamus sagittis lacus vel augue laoreet rutrum faucibus.’" title="Left Popover">
    Popover on left
</b-button>

<b-button variant="success" id="popover-button-variant" href="#" tabindex="0">Dismissible popover</b-button>

<b-popover target="popover-button-variant" variant="danger" triggers="focus">
    <template #title>Dismissible Popover</template> And here some amazing content. Its very engaging. Right?
</b-popover>`)],-1),D=n("p",{class:"text-muted"},"Tooltip example are available with follwing options, Directions are mirrored when using Bootstrap in RTL.",-1),z={class:"hstack flex-wrap gap-2"},M=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),I=n("pre",{class:"language-markup",style:{height:"250px"}},[n("code",null,`<!-- Tooltips -->
<div class="hstack flex-wrap gap-2">
    <b-button variant="light" v-b-tooltip.hover title="Tooltip on top">Tooltip on top</b-button>

    <b-button variant="light" v-b-tooltip.hover.right title="Tooltip on right">Tooltip on right</b-button>

    <b-button variant="light" v-b-tooltip.hover.bottom title="Tooltip on bottom">Tooltip on bottom</b-button>

    <b-button variant="light" v-b-tooltip.hover.left title="Tooltip on left">Tooltip on left</b-button>

    <b-button variant="primary" v-b-tooltip.hover title="<em>Tooltip</em> <u>with</u> <b>HTML</b>"> Tooltip with HTML</b-button>
</div>`)],-1),A=n("p",{class:"text-muted"},[l("Use the "),n("code",null,'data-bs-custom-class="*-tooltip" '),l(" attributes to make a custom tooltip colors.")],-1),G={class:"hstack flex-wrap gap-2"},j=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),W=n("pre",{class:"language-markup",style:{height:"250px"}},[n("code",null,`<b-button variant="primary" v-b-tooltip.hover.v-danger title="Tooltip primary">Primary Tooltip</b-button>

<b-button variant="secondary" v-b-tooltip.hover.v-secondary title="Tooltip secondary">Secondary Tooltip</b-button>

<b-button variant="success" v-b-tooltip.hover.v-success title="Tooltip success">Success Tooltip</b-button>

<b-button variant="danger" v-b-tooltip.hover.v-danger title="Tooltip danger">Danger Tooltip</b-button>

<b-button variant="info" v-b-tooltip.hover.v-info title="Tooltip info">Info Tooltip</b-button>

<b-button variant="warning" v-b-tooltip.hover.v-warning title="Tooltip warning">Warning Tooltip</b-button>

<b-button variant="dark" v-b-tooltip.hover.v-dark title="Tooltip dark">Dark Tooltip</b-button>`)],-1),q=n("p",{class:"text-muted"},"Indicate the current page’s location within a navigational hierarchy",-1),Y=n("nav",{"aria-label":"breadcrumb"},[n("ol",{class:"breadcrumb p-3 py-2 bg-light"},[n("li",{class:"breadcrumb-item active","aria-current":"page"},"Home")])],-1),E={"aria-label":"breadcrumb"},F={class:"breadcrumb p-3 py-2 bg-light"},J={class:"breadcrumb-item"},K=n("li",{class:"breadcrumb-item active","aria-current":"page"},"Library",-1),O={"aria-label":"breadcrumb"},Q={class:"breadcrumb p-3 py-2 bg-light"},X={class:"breadcrumb-item"},Z={class:"breadcrumb-item"},$=n("li",{class:"breadcrumb-item active","aria-current":"page"},"General",-1),ee={"aria-label":"breadcrumb"},te={class:"breadcrumb p-3 py-2 bg-light mb-0"},ne={class:"breadcrumb-item"},le=n("i",{class:"ri-home-5-fill"},null,-1),ae={class:"breadcrumb-item"},ie=n("li",{class:"breadcrumb-item active","aria-current":"page"},"General",-1),oe=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),se=n("pre",{class:"language-markup",style:{height:"250px"}},[n("code",null,`<b-breadcrumb class="p-3 py-2 bg-light">
    <b-breadcrumb-item href="#home"> Home </b-breadcrumb-item>
</b-breadcrumb>

<b-breadcrumb class="p-3 py-2 bg-light">
  <b-breadcrumb-item href="#home"> Home </b-breadcrumb-item>
  <b-breadcrumb-item href="#library"> Library </b-breadcrumb-item>
</b-breadcrumb>

<b-breadcrumb class="p-3 py-2 bg-light">
  <b-breadcrumb-item href="#home"> Home </b-breadcrumb-item>
  <b-breadcrumb-item href="#base-ui"> Base UI </b-breadcrumb-item>
  <b-breadcrumb-item href="#general"> General </b-breadcrumb-item>
</b-breadcrumb>

<b-breadcrumb class="p-3 py-2 bg-light">
  <b-breadcrumb-item href="#home"> <i class="ri-home-5-fill"></i> </b-breadcrumb-item>
  <b-breadcrumb-item href="#base-ui"> Base UI </b-breadcrumb-item>
  <b-breadcrumb-item href="#general"> General </b-breadcrumb-item>
</b-breadcrumb>`)],-1),re=n("h5",{class:"fs-base"},"Default Pagination",-1),pe=n("p",{class:"text-muted"},[l("Use "),n("code",null,"pagination"),l(" class to ul element to indicate a series of related content exists across multiple pages.")],-1),ue={class:"mt-4 mt-lg-0"},be=n("h5",{class:"fs-base"},"Disabled and Active states",-1),de=n("p",{class:"text-muted"},[l("Use "),n("code",null,"disabled"),l(" class to links that appear un-clickable and "),n("code",null,"active"),l(" class to indicate the current page.")],-1),ce=n("i",{class:"mdi mdi-chevron-left"},null,-1),ge=n("i",{class:"mdi mdi-chevron-right"},null,-1),me={class:"mt-4"},ve=n("h5",{class:"fs-base"},"Sizing",-1),he=n("p",{class:"text-muted"},[l("Use "),n("code",null,"pagination-lg"),l(" or "),n("code",null,"pagination-sm"),l(" to set different pagination sizes.")],-1),_e={class:"mt-4"},fe=n("h5",{class:"fs-base"},"Alignment",-1),ke=n("p",{class:"text-muted"},[l("Use "),n("code",null,"justify-content-start"),l(", "),n("code",null,"justify-content-start"),l(", or "),n("code",null,"justify-content-start"),l(", class to pagination class to change the alignment of pagination respectively. ")],-1),xe={class:"mt-4"},we=n("h5",{class:"fs-base"},"Custom Separated Pagination",-1),ye=n("p",{class:"text-muted"},[l("Use "),n("code",null,"pagination-separated"),l(" class to pagination class to set custom separated pagination.")],-1),Pe={class:"mt-4"},Te=n("h5",{class:"fs-base"},"Custom Rounded Pagination",-1),Se=n("p",{class:"text-muted"},[l("Use "),n("code",null,"pagination-rounded"),l(" class to pagination class to set custom rounded pagination.")],-1),Ve=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Le=n("pre",{class:"language-markup",style:{height:"250px"}},[n("code",null,`<nav aria-label="Page navigation example">
    <ul class="pagination">
        <li class="page-item"><b-link class="page-link" href="#">Previous</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">1</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">2</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">3</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">Next</b-link></li>
    </ul>
</nav>`),l(`

`),n("code",null,`<nav aria-label="Page navigation example">
    <ul class="pagination">
        <li class="page-item">
            <b-link class="page-link" href="#" aria-label="Previous">
                <i class="mdi mdi-chevron-left"></i>
            </b-link>
        </li>
        <li class="page-item"><b-link class="page-link" href="#">1</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">2</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">3</b-link></li>
        <li class="page-item">
            <b-link class="page-link" href="#" aria-label="Next">
                <i class="mdi mdi-chevron-right"></i>
            </b-link>
        </li>
    </ul>
</nav>`),l(`


`),n("code",null,`<!-- Pagination Disabled & Active -->
<nav aria-label="...">
    <ul class="pagination">
        <li class="page-item disabled">
            <b-link class="page-link" href="#" tabindex="-1">Previous</b-link>
        </li>
        <li class="page-item"><b-link class="page-link" href="#">1</b-link></li>
        <li class="page-item active">
            <b-link class="page-link" href="#">2 <span class="visually-hidden">(current)</span></b-link>
        </li>
        <li class="page-item"><b-link class="page-link" href="#">3</b-link></li>
        <li class="page-item">
            <b-link class="page-link" href="#">Next</b-link>
        </li>
    </ul>
</nav>`),l(`

`),n("code",null,`<nav aria-label="...">
    <ul class="pagination">
        <li class="page-item disabled">
            <span class="page-link"><i class="mdi mdi-chevron-left"></i></span>
        </li>
        <li class="page-item"><b-link class="page-link" href="#">1</b-link></li>
        <li class="page-item active">
            <span class="page-link">
                2
            <span class="visually-hidden">(current)</span>
            </span>
        </li>
        <li class="page-item"><b-link class="page-link" href="#">3</b-link></li>
        <li class="page-item">
            <b-link class="page-link" href="#"><i class="mdi mdi-chevron-right"></i></b-link>
        </li>
    </ul>
</nav>`),l(`


`),n("code",null,`<!-- Pagination sizing -->

<!-- Pagination Large -->
<nav aria-label="...">
    <ul class="pagination pagination-lg">
        <li class="page-item disabled">
            <b-link class="page-link" href="#" tabindex="-1">Previous</b-link>
        </li>
        <li class="page-item"><b-link class="page-link" href="#">1</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">2</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">3</b-link></li>
        <li class="page-item">
            <b-link class="page-link" href="#">Next</b-link>
        </li>
    </ul>
</nav>`),l(`

`),n("code",null,`<!-- Pagination Small -->
<nav aria-label="...">
    <ul class="pagination pagination-sm">
        <li class="page-item disabled">
            <b-link class="page-link" href="#" tabindex="-1">Previous</b-link>
        </li>
        <li class="page-item"><b-link class="page-link" href="#">1</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">2</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">3</b-link></li>
        <li class="page-item">
            <b-link class="page-link" href="#">Next</b-link>
        </li>
    </ul>
</nav>`),l(`


`),n("code",null,`<!-- Pagination Alignment -->

<!-- Center Alignment -->
<nav aria-label="Page navigation example">
    <ul class="pagination justify-content-center">
        <li class="page-item disabled">
            <b-link class="page-link" href="#" tabindex="-1">Previous</b-link>
        </li>
        <li class="page-item"><b-link class="page-link" href="#">1</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">2</b-link></li>
        <li class="page-item"><b-link class="page-link" href="#">3</b-link></li>
        <li class="page-item">
            <b-link class="page-link" href="#">Next</b-link>
        </li>
    </ul>
</nav>`),l(`

`),n("code",null,`<!-- Right Alignment -->
<nav aria-label="Page navigation example">
        <ul class="pagination justify-content-end">
            <li class="page-item disabled">
                <b-link class="page-link" href="#" tabindex="-1">Previous</b-link>
            </li>
            <li class="page-item"><b-link class="page-link" href="#">1</b-link></li>
            <li class="page-item"><b-link class="page-link" href="#">2</b-link></li>
            <li class="page-item"><b-link class="page-link" href="#">3</b-link></li>
            <li class="page-item">
                <b-link class="page-link" href="#">Next</b-link>
            </li>
        </ul>
</nav>`),l(`


`),n("code",null,`<!-- Pagination Rounded -->
<ul class="pagination pagination-rounded">
    <li class="page-item disabled">
        <b-link href="#" class="page-link"><i class="mdi mdi-chevron-left"></i></b-link>
    </li>
    <li class="page-item">
        <b-link href="#" class="page-link">1</b-link>
    </li>
    <li class="page-item active">
        <b-link href="#" class="page-link">2</b-link>
    </li>
    <li class="page-item">
        <b-link href="#" class="page-link">3</b-link>
    </li>
    <li class="page-item">
        <b-link href="#" class="page-link">4</b-link>
    </li>
    <li class="page-item">
        <b-link href="#" class="page-link">5</b-link>
    </li>
    <li class="page-item">
        <b-link href="#" class="page-link"><i class="mdi mdi-chevron-right"></i></b-link>
    </li>
</ul>`)],-1),Ce=n("h5",{class:"fs-base"},"Border spinner",-1),Ue=n("p",{class:"text-muted"},[l("Use "),n("code",null,"spinner-border"),l(" class for a lightweight loading indicator.")],-1),He={class:"d-flex flex-wrap gap-3 mb-2"},Re=n("h5",{class:"fs-base"},"Growing spinner",-1),Ne=n("p",{class:"text-muted"},[l("Use "),n("code",null,"spinner-grow"),l(" class for a lightweight spinner with growing effect.")],-1),Be={class:"d-flex flex-wrap gap-3 mb-2"},De=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),ze=n("pre",{class:"language-markup",style:{height:"250px"}},[n("code",null,`<!-- Border spinner -->
<b-spinner variant="primary"></b-spinner>

<b-spinner variant="secondary"></b-spinner>

<b-spinner variant="success"></b-spinner>

<b-spinner variant="info"></b-spinner>

<b-spinner variant="warning"></b-spinner>

<b-spinner variant="danger"></b-spinner>

<b-spinner variant="dark"></b-spinner>

<b-spinner variant="light"></b-spinner>`),l(`


`),n("code",null,`<!-- Growing spinner -->
<b-spinner type="grow" variant="primary"></b-spinner>

<b-spinner type="grow" variant="secondary"></b-spinner>

<b-spinner type="grow" variant="success"></b-spinner>

<b-spinner type="grow" variant="info"></b-spinner>

<b-spinner type="grow" variant="warning"></b-spinner>

<b-spinner type="grow" variant="danger"></b-spinner>

<b-spinner type="grow" variant="dark"></b-spinner>

<b-spinner type="grow" variant="light"></b-spinner>`)],-1),Me=n("p",{class:"text-muted"},[l("Add "),n("code",null,".spinner-border-sm"),l(" and "),n("code",null,".spinner-grow-sm"),l(" to make a smaller spinner that can quickly be used within other components.")],-1),Ie={class:"d-flex gap-4"},Ae=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Ge=n("pre",{class:"language-markup"},[n("code",null,`<b-spinner small label="Small Spinning" />
                                
<b-spinner small label="Small Spinner" type="grow" />`),l(`

`),n("code",null,`<b-spinner style="width: 3rem; height: 3rem;" label="Large Spinner" />
    
<b-spinner style="width: 3rem; height: 3rem;" label="Large Spinner" type="grow" />`)],-1),je=n("p",{class:"text-muted"},"Use spinners within buttons to indicate an action is currently processing or taking place. You may also swap the text out of the spinner element and utilize button text as needed.",-1),We={class:"d-flex gap-2 flex-wrap"},qe=n("span",{class:"sr-only"}," Loading...",-1),Ye=n("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Ee=n("pre",{class:"language-markup"},[n("code",null,'<b-button variant="primary" disabled> <b-spinner small /> </b-button>'),l(`

`),n("code",null,'<b-button variant="primary" disabled> <b-spinner small /> <span class="sr-only"> Loading...</span> </b-button>'),l(`

`),n("code",null,'<b-button variant="primary" disabled> <b-spinner small type="grow" /> </b-button>'),l(`

`),n("code",null,'<b-button variant="primary" disabled> <b-spinner small type="grow" /> Loading... </b-button>')],-1);function Fe(Je,r,Ke,Oe,a,Qe){const P=d("PageHeader"),f=d("b-card-title"),k=d("b-card-header"),s=d("b-button"),w=d("b-popover"),i=d("b-card-body"),x=d("b-card"),p=d("b-col"),_=d("b-row"),y=d("b-link"),b=d("b-pagination"),o=d("b-spinner"),T=d("Layout"),m=C("b-tooltip");return g(),c(T,null,{default:t(()=>[e(P,{title:a.title,items:a.items},null,8,["title","items"]),e(_,null,{default:t(()=>[e(p,{lg:"12"},{default:t(()=>[e(x,{"no-body":""},{default:t(()=>[e(k,null,{default:t(()=>[e(f,{class:"mb-0"},{default:t(()=>[l("Popovers")]),_:1})]),_:1}),e(i,null,{default:t(()=>[H,n("div",R,[e(s,{variant:"light",id:"popover-button-top"},{default:t(()=>[l(" Popover on top ")]),_:1}),e(w,{target:"popover-button-top",triggers:"focus",html:"",placement:"top"},{title:t(()=>[l("Top Popover")]),default:t(()=>[l(" Vivamus sagittis lacus vel augue laoreet rutrum faucibus. ")]),_:1}),e(s,{variant:"light",id:"popover-button-right"},{default:t(()=>[l(" Popover on right ")]),_:1}),e(w,{target:"popover-button-right",triggers:"focus",html:"",placement:"right"},{title:t(()=>[l("Right Popover")]),default:t(()=>[l(" Vivamus sagittis lacus vel augue laoreet rutrum faucibus. ")]),_:1}),e(s,{variant:"light",id:"popover-button-bottom"},{default:t(()=>[l(" Popover on bottom ")]),_:1}),e(w,{target:"popover-button-bottom",triggers:"focus",html:"",placement:"bottom"},{title:t(()=>[l("Bottom Popover")]),default:t(()=>[l(" Vivamus sagittis lacus vel augue laoreet rutrum faucibus. ")]),_:1}),e(s,{variant:"light",id:"popover-button-left"},{default:t(()=>[l(" Popover on left ")]),_:1}),e(w,{target:"popover-button-left",triggers:"focus",html:"",placement:"left"},{title:t(()=>[l("Left Popover")]),default:t(()=>[l(" Vivamus sagittis lacus vel augue laoreet rutrum faucibus. ")]),_:1}),e(s,{variant:"success",id:"popover-button-variant",href:"#",tabindex:"0"},{default:t(()=>[l("Dismissible popover ")]),_:1}),e(w,{target:"popover-button-variant",variant:"danger",triggers:"focus",html:""},{title:t(()=>[l("Dismissible Popover")]),default:t(()=>[l(" And here some amazing content. Its very engaging. Right? ")]),_:1})])]),_:1}),e(i,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:t(()=>[N]),_:1}),e(i,null,{default:t(()=>[B]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:t(()=>[e(p,{lg:"12"},{default:t(()=>[e(x,{"no-body":""},{default:t(()=>[e(k,null,{default:t(()=>[e(f,{class:"mb-0"},{default:t(()=>[l("Tooltips")]),_:1})]),_:1}),e(i,null,{default:t(()=>[D,n("div",z,[h((g(),c(s,{variant:"light",title:"Tooltip on top"},{default:t(()=>[l("Tooltip on top")]),_:1})),[[m,void 0,void 0,{hover:!0}]]),h((g(),c(s,{variant:"light",title:"Tooltip on right"},{default:t(()=>[l("Tooltip on right")]),_:1})),[[m,void 0,void 0,{hover:!0,right:!0}]]),h((g(),c(s,{variant:"light",title:"Tooltip on bottom"},{default:t(()=>[l("Tooltip on bottom")]),_:1})),[[m,void 0,void 0,{hover:!0,bottom:!0}]]),h((g(),c(s,{variant:"light",title:"Tooltip on left"},{default:t(()=>[l("Tooltip on left")]),_:1})),[[m,void 0,void 0,{hover:!0,left:!0}]]),h((g(),c(s,{variant:"primary",title:"<em>Tooltip</em> <u>with</u> <b>HTML</b>"},{default:t(()=>[l(" Tooltip with HTML")]),_:1})),[[m,void 0,void 0,{hover:!0}]])])]),_:1}),e(i,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:t(()=>[M]),_:1}),e(i,null,{default:t(()=>[I]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:t(()=>[e(p,{lg:"12"},{default:t(()=>[e(x,{"no-body":""},{default:t(()=>[e(k,null,{default:t(()=>[e(f,{class:"mb-0"},{default:t(()=>[l("Tooltips Custom Colors")]),_:1})]),_:1}),e(i,null,{default:t(()=>[A,n("div",G,[h((g(),c(s,{variant:"primary",title:"Tooltip primary"},{default:t(()=>[l("Primary Tooltip")]),_:1})),[[m,void 0,void 0,{hover:!0,"v-danger":!0}]]),h((g(),c(s,{variant:"secondary",title:"Tooltip secondary"},{default:t(()=>[l("Secondary Tooltip")]),_:1})),[[m,void 0,void 0,{hover:!0,"v-secondary":!0}]]),h((g(),c(s,{variant:"success",title:"Tooltip success"},{default:t(()=>[l("Success Tooltip")]),_:1})),[[m,void 0,void 0,{hover:!0,"v-success":!0}]]),h((g(),c(s,{variant:"danger",title:"Tooltip danger"},{default:t(()=>[l("Danger Tooltip")]),_:1})),[[m,void 0,void 0,{hover:!0,"v-danger":!0}]]),h((g(),c(s,{variant:"info",title:"Tooltip info"},{default:t(()=>[l("Info Tooltip")]),_:1})),[[m,void 0,void 0,{hover:!0,"v-info":!0}]]),h((g(),c(s,{variant:"warning",title:"Tooltip warning"},{default:t(()=>[l("Warning Tooltip")]),_:1})),[[m,void 0,void 0,{hover:!0,"v-warning":!0}]]),h((g(),c(s,{variant:"dark",title:"Tooltip dark"},{default:t(()=>[l("Dark Tooltip")]),_:1})),[[m,void 0,void 0,{hover:!0,"v-dark":!0}]])])]),_:1}),e(i,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:t(()=>[j]),_:1}),e(i,null,{default:t(()=>[W]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:t(()=>[e(p,{lg:"12"},{default:t(()=>[e(x,{"no-body":""},{default:t(()=>[e(k,null,{default:t(()=>[e(f,{class:"mb-0"},{default:t(()=>[l("Breadcrumb")]),_:1})]),_:1}),e(i,null,{default:t(()=>[q,n("div",null,[Y,n("nav",E,[n("ol",F,[n("li",J,[e(y,{href:"#"},{default:t(()=>[l("Home")]),_:1})]),K])]),n("nav",O,[n("ol",Q,[n("li",X,[e(y,{href:"#"},{default:t(()=>[l("Home")]),_:1})]),n("li",Z,[e(y,{href:"#"},{default:t(()=>[l("Base UI")]),_:1})]),$])]),n("nav",ee,[n("ol",te,[n("li",ne,[e(y,{href:"#"},{default:t(()=>[le]),_:1})]),n("li",ae,[e(y,{href:"#"},{default:t(()=>[l("Base UI")]),_:1})]),ie])])])]),_:1}),e(i,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:t(()=>[oe]),_:1}),e(i,null,{default:t(()=>[se]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:t(()=>[e(p,{lg:"12"},{default:t(()=>[e(x,{"no-body":""},{default:t(()=>[e(k,null,{default:t(()=>[e(f,{class:"mb-0"},{default:t(()=>[l("Pagination")]),_:1})]),_:1}),e(i,null,{default:t(()=>[n("div",null,[e(_,null,{default:t(()=>[e(p,{lg:"6"},{default:t(()=>[re,pe,e(b,{"total-rows":9,"per-page":3,"hide-goto-end-buttons":"true","prev-text":"Previous","next-text":"Next"}),e(b,{"total-rows":9,"per-page":3,"hide-goto-end-buttons":"true"},{"prev-text":t(()=>[l("←   Prev")]),"next-text":t(()=>[l("Next   →")]),_:1})]),_:1}),e(p,{lg:"6"},{default:t(()=>[n("div",ue,[be,de,e(b,{modelValue:a.ex1CurrentPage,"onUpdate:modelValue":r[0]||(r[0]=u=>a.ex1CurrentPage=u),"total-rows":a.ex1Rows,"per-page":a.ex1PerPage,"hide-goto-end-buttons":"true"},{"prev-text":t(()=>[l("←   Prev")]),"next-text":t(()=>[l("Next   →")]),_:1},8,["modelValue","total-rows","per-page"]),e(b,{modelValue:a.ex1CurrentPage1,"onUpdate:modelValue":r[1]||(r[1]=u=>a.ex1CurrentPage1=u),"total-rows":a.ex1Rows1,"per-page":a.ex1PerPage1,"hide-goto-end-buttons":"true"},{"prev-text":t(()=>[ce]),"next-text":t(()=>[ge]),_:1},8,["modelValue","total-rows","per-page"])])]),_:1})]),_:1}),e(_,null,{default:t(()=>[e(p,{lg:"6"},{default:t(()=>[n("div",me,[ve,he,e(b,{"total-rows":9,"per-page":3,"hide-goto-end-buttons":"true",size:"lg",class:"flex-wrap"},{"prev-text":t(()=>[l("←   Prev")]),"next-text":t(()=>[l("Next   →")]),_:1}),e(b,{"total-rows":9,"per-page":3,"hide-goto-end-buttons":"true",size:"sm"},{"prev-text":t(()=>[l("←   Prev")]),"next-text":t(()=>[l("Next   →")]),_:1})])]),_:1}),e(p,{lg:"6"},{default:t(()=>[n("div",_e,[fe,ke,e(b,{"total-rows":9,"per-page":3,"hide-goto-end-buttons":"true",align:"center"},{"prev-text":t(()=>[l("←   Prev")]),"next-text":t(()=>[l("Next   →")]),_:1}),e(b,{"total-rows":9,"per-page":3,"hide-goto-end-buttons":"true",align:"end"},{"prev-text":t(()=>[l("←   Prev")]),"next-text":t(()=>[l("Next   →")]),_:1})])]),_:1})]),_:1}),e(_,null,{default:t(()=>[e(p,{lg:"6"},{default:t(()=>[n("div",xe,[we,ye,e(b,{modelValue:a.ex1CurrentPage2,"onUpdate:modelValue":r[2]||(r[2]=u=>a.ex1CurrentPage2=u),"total-rows":a.ex1Rows2,"per-page":a.ex1PerPage2,"prev-text":"←","next-text":"→","hide-goto-end-buttons":"true",size:"lg",class:"pagination-separated flex-wrap"},null,8,["modelValue","total-rows","per-page"]),e(b,{modelValue:a.ex1CurrentPage2,"onUpdate:modelValue":r[3]||(r[3]=u=>a.ex1CurrentPage2=u),"total-rows":a.ex1Rows2,"per-page":a.ex1PerPage2,"prev-text":"←","next-text":"→","hide-goto-end-buttons":"true",class:"pagination-separated flex-wrap"},null,8,["modelValue","total-rows","per-page"]),e(b,{modelValue:a.ex1CurrentPage2,"onUpdate:modelValue":r[4]||(r[4]=u=>a.ex1CurrentPage2=u),"total-rows":a.ex1Rows2,"per-page":a.ex1PerPage2,"prev-text":"←","next-text":"→","hide-goto-end-buttons":"true",size:"sm",class:"pagination-separated"},null,8,["modelValue","total-rows","per-page"])])]),_:1}),e(p,{lg:"6"},{default:t(()=>[n("div",Pe,[Te,Se,e(b,{modelValue:a.ex1CurrentPage3,"onUpdate:modelValue":r[5]||(r[5]=u=>a.ex1CurrentPage3=u),"total-rows":a.ex1Rows3,"per-page":a.ex1PerPage3,pills:"","prev-text":"←","next-text":"→","hide-goto-end-buttons":"true",size:"lg",class:"pagination-rounded flex-wrap"},null,8,["modelValue","total-rows","per-page"]),e(b,{modelValue:a.ex1CurrentPage3,"onUpdate:modelValue":r[6]||(r[6]=u=>a.ex1CurrentPage3=u),"total-rows":a.ex1Rows3,"per-page":a.ex1PerPage3,pills:"","prev-text":"←","next-text":"→","hide-goto-end-buttons":"true",class:"pagination-rounded flex-wrap"},null,8,["modelValue","total-rows","per-page"]),e(b,{modelValue:a.ex1CurrentPage3,"onUpdate:modelValue":r[7]||(r[7]=u=>a.ex1CurrentPage3=u),"total-rows":a.ex1Rows3,"per-page":a.ex1PerPage3,pills:"","prev-text":"←","next-text":"→","hide-goto-end-buttons":"true",size:"sm",class:"pagination-rounded"},null,8,["modelValue","total-rows","per-page"])])]),_:1})]),_:1})])]),_:1}),e(i,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:t(()=>[Ve]),_:1}),e(i,null,{default:t(()=>[Le]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:t(()=>[e(p,{lg:"12"},{default:t(()=>[e(x,{"no-body":""},{default:t(()=>[e(k,null,{default:t(()=>[e(f,{class:"mb-0"},{default:t(()=>[l("Spinners")]),_:1})]),_:1}),e(i,null,{default:t(()=>[n("div",null,[e(_,null,{default:t(()=>[e(p,{lg:"6"},{default:t(()=>[n("div",null,[Ce,Ue,n("div",He,[e(o,{variant:"primary",label:"Spinning"}),e(o,{variant:"secondary",label:"Spinning"}),e(o,{variant:"success",label:"Spinning"}),e(o,{variant:"info",label:"Spinning"}),e(o,{variant:"warning",label:"Spinning"}),e(o,{variant:"danger",label:"Spinning"}),e(o,{variant:"dark",label:"Spinning"}),e(o,{variant:"light",label:"Spinning"})])])]),_:1}),e(p,{lg:"6"},{default:t(()=>[n("div",null,[Re,Ne,n("div",Be,[e(o,{variant:"primary",type:"grow",label:"Spinning"}),e(o,{variant:"secondary",type:"grow",label:"Spinning"}),e(o,{variant:"success",type:"grow",label:"Spinning"}),e(o,{variant:"info",type:"grow",label:"Spinning"}),e(o,{variant:"warning",type:"grow",label:"Spinning"}),e(o,{variant:"danger",type:"grow",label:"Spinning"}),e(o,{variant:"dark",type:"grow",label:"Spinning"}),e(o,{variant:"light",type:"grow",label:"Spinning"})])])]),_:1})]),_:1})])]),_:1}),e(i,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:t(()=>[De]),_:1}),e(i,null,{default:t(()=>[ze]),_:1})]),_:1})]),_:1})]),_:1}),e(_,null,{default:t(()=>[e(p,{lg:"6"},{default:t(()=>[e(x,{"no-body":""},{default:t(()=>[e(k,null,{default:t(()=>[e(f,{class:"mb-0"},{default:t(()=>[l("Spinners Size")]),_:1})]),_:1}),e(i,null,{default:t(()=>[Me,n("div",Ie,[e(o,{small:"",label:"Small Spinning"}),e(o,{small:"",label:"Small Spinner",type:"grow"}),e(o,{style:{width:"3rem",height:"3rem"},label:"Large Spinner"}),e(o,{style:{width:"3rem",height:"3rem"},label:"Large Spinner",type:"grow"})])]),_:1}),e(i,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:t(()=>[Ae]),_:1}),e(i,null,{default:t(()=>[Ge]),_:1})]),_:1})]),_:1}),e(p,{lg:"6"},{default:t(()=>[e(x,{"no-body":""},{default:t(()=>[e(k,null,{default:t(()=>[e(f,{class:"mb-0"},{default:t(()=>[l("Spinners Buttons")]),_:1})]),_:1}),e(i,null,{default:t(()=>[je,n("div",We,[e(s,{variant:"primary",disabled:""},{default:t(()=>[e(o,{small:""})]),_:1}),e(s,{variant:"primary",disabled:""},{default:t(()=>[e(o,{small:""}),qe]),_:1}),e(s,{variant:"primary",disabled:""},{default:t(()=>[e(o,{small:"",type:"grow"})]),_:1}),e(s,{variant:"primary",disabled:""},{default:t(()=>[e(o,{small:"",type:"grow"}),l(" Loading... ")]),_:1})])]),_:1}),e(i,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:t(()=>[Ye]),_:1}),e(i,null,{default:t(()=>[Ee]),_:1})]),_:1})]),_:1})]),_:1})]),_:1})}const lt=L(U,[["render",Fe]]);export{lt as default};
