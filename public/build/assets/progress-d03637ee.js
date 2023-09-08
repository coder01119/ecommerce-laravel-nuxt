<<<<<<<< HEAD:public/build/assets/progress-5d7f9ac0.js
import{L as _}from"./main-6038df3c.js";import{P as f}from"./page-header-97d52633.js";import"./prism-ca2db7c1.js";import{_ as h,r as u,i as x,w as e,o as y,a as s,d as t,b as a}from"../js/app2.js";import"./index-0b9ef894.js";import"./avatar-5-a0b2da24.js";const w={data(){return{title:"Progress",items:[{text:"Base UI",href:"/"},{text:"Progress",active:!0}]}},components:{Layout:_,PageHeader:f}},P=a("p",{class:"text-muted"},[t("Use "),a("code",null,"progress"),t(" class to show default progress.")],-1),k=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),L=a("pre",{class:"language-markup",style:{height:"240px"}},[a("code",null,`<!-- Base Examples -->
========
import{L as _}from"./main-1e5cb727.js";import{P as f}from"./page-header-f500f0b1.js";import"./prism-4142ed99.js";import{_ as h,r as u,e as x,w as e,o as y,a as s,d as t,b as a}from"../js/app2.js";import"./index-d8754a1a.js";import"./avatar-5-18a38c58.js";const w={data(){return{title:"Progress",items:[{text:"Base UI",href:"/"},{text:"Progress",active:!0}]}},components:{Layout:_,PageHeader:f}},P=a("p",{class:"text-muted"},[t("Use "),a("code",null,"progress"),t(" class to show default progress.")],-1),k=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),L=a("pre",{class:"language-markup",style:{height:"240px"}},[a("code",null,`<!-- Base Examples -->
>>>>>>>> 69dafff0be88d0d2d522918d1be04f4ab9621a5e:public/build/assets/progress-d03637ee.js
    <b-progress :value="0" class="mb-4"></b-progress>

    <b-progress :value="25" class="mb-4"></b-progress>
                        
    <b-progress :value="50" class="mb-4"></b-progress>
                        
    <b-progress :value="75" class="mb-4"></b-progress>
                            
    <b-progress :value="100">`)],-1),H=a("p",{class:"text-muted"},[t("Use "),a("code",null,"bg-"),t(" class to progress bar class with the below-mentioned color variation to set the background color progress bar.")],-1),U=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),M=a("pre",{class:"language-markup",style:{height:"240px"}},[t(""),a("code",null,`<!-- Progress with background color -->
    <b-progress :value="15" variant="primary" class="mb-4"></b-progress>

    <b-progress :value="25" variant="success" class="mb-4"></b-progress>

    <b-progress :value="50" variant="info" class="mb-4"></b-progress>

    <b-progress :value="75" variant="warning" class="mb-4"></b-progress>

    <b-progress :value="100" variant="danger" class="mb-4"></b-progress>`)],-1),T=a("p",{class:"text-muted"},"Add labels to your progress bars by placing text within the progress-bar.",-1),S=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),B=a("pre",{class:"language-markup"},[t(""),a("code",null,`<!-- Labels Example -->
    <b-progress :value="25" variant="primary" class="mb-4" show-value ></b-progress>
`)],-1),z=a("p",{class:"text-muted"},[t("Use "),a("code",null,"bg-"),t(" class to progress bar class with the below-mentioned color to change the appearance of individual progress bars.")],-1),C=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),A=a("pre",{class:"language-markup",style:{height:"90px"}},[a("code",null,`<!-- Multiple Bars -->
<b-progress>
    <b-progress-bar :value="15" variant="primary" />
    <b-progress-bar :value="30" variant="success" />
    <b-progress-bar :value="20" variant="info" />
</b-progress>`)],-1),E=a("p",{class:"text-muted"},[t("Use "),a("code",null,"progress-sm"),t(", "),a("code",null,"progress-lg"),t(", or "),a("code",null,"progress-xl"),t(" class to set the different heights of progress. ")],-1),N={class:"mb-4"},V=a("h5",{class:"fs-sm"},"Small Progress",-1),D={class:"mb-4"},$=a("h5",{class:"fs-sm"},"Default Progress ",-1),G={class:"mb-4"},I=a("h5",{class:"fs-sm"},"Large Progress",-1),j=a("h5",{class:"fs-sm"},"Extra Large Progress",-1),q=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),F=a("pre",{class:"language-markup",style:{height:"310px"}},[t(""),a("code",null,`<!-- Prgress -->
    <b-progress :value="25" class="progress-sm" variant="primary"></b-progress>

    <b-progress :value="40" variant="success"></b-progress>

    <b-progress :value="50" class="progress-lg" variant="warning"></b-progress>

    <b-progress :value="70" class="progress-xl" variant="danger"></b-progress>`)],-1),J=a("p",{class:"text-muted"},[t("Use "),a("code",null,"progress-bar-striped"),t(" class to add strip to the progress.")],-1),K=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),O=a("pre",{class:"language-markup"},[t(""),a("code",null,`<!-- Striped Prgress -->
    <b-progress striped :value="25" variant="primary"></b-progress>

    <b-progress striped :value="40" variant="success"></b-progress>`)],-1),Q=a("p",{class:"text-muted"},[t("Use "),a("code",null,"progress-bar-striped progress-bar-animated"),t(" class to add strip with animation to the progress.")],-1),R=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),W=a("pre",{class:"language-markup"},[t(""),a("code",null,'<b-progress striped animated :value="75" variant="primary"></b-progress>')],-1),X=a("p",{class:"text-muted"},[t("Use "),a("code",null,"bg-gradient"),t(" class to show gradient progress bar.")],-1),Y=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Z=a("pre",{class:"language-markup"},[a("code",null,`<b-progress :value="15"  class="bg-gradient" variant="primary"></b-progress>

    <b-progress :value="25"  class="bg-gradient" variant="success"></b-progress>
                            
    <b-progress :value="50"  class="bg-gradient" variant="info"></b-progress>
                            
    <b-progress :value="75"  class="bg-gradient" variant="warning"></b-progress>
                            
    <b-progress :value="100" class="bg-gradient"  variant="danger"></b-progress>`)],-1),ss=a("p",{class:"text-muted"},[t("Use "),a("code",null,"animated-progress"),t(" class to show progress with animation.")],-1),es=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),as=a("pre",{class:"language-markup"},[a("code",null,`<b-progress animated :value="15" variant="primary"></b-progress>

    <b-progress animated :value="25" variant="success"></b-progress>
                            
    <b-progress animated :value="50" variant="info"></b-progress>
                            
    <b-progress animated :value="75" variant="warning"></b-progress>
                            
    <b-progress animated :value="100" variant="danger"></b-progress>`)],-1),ts=a("p",{class:"text-muted"},[t("Use "),a("code",null,"animated-progress custom-progess "),t(" class to show custom progress with animation.")],-1),rs=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),ls=a("pre",{class:"language-markup"},[t(""),a("code",null,`<b-progress animated :value="15" class="custom-progress mb-4" variant="primary"></b-progress>

    <b-progress animated :value="25" class="custom-progress mb-4" variant="success"></b-progress>
    
    <b-progress animated :value="50" class="custom-progress mb-4" variant="info"></b-progress>
    
    <b-progress animated :value="75" class="custom-progress mb-4" variant="warning"></b-progress>
    
    <b-progress animated :value="100" class="custom-progress" variant="danger"></b-progress>`)],-1),os=a("p",{class:"text-muted"},[t("Use "),a("code",null,"animated-progress custom-progess progress-label"),t(" class to show custom progress with animation and label. ")],-1),ns={class:"d-flex align-items-center pb-2 mt-4"},ds=a("div",{class:"flex-shrink-0 me-3"},[a("div",{class:"avatar-xs"},[a("div",{class:"avatar-title bg-light rounded-circle text-muted fs-lg"},[a("i",{class:"mdi mdi-facebook"})])])],-1),is={class:"flex-grow-1"},cs=a("div",{class:"label"},"15%",-1),us={class:"d-flex align-items-center py-2"},gs=a("div",{class:"flex-shrink-0 me-3"},[a("div",{class:"avatar-xs"},[a("div",{class:"avatar-title bg-light rounded-circle text-muted fs-lg"},[a("i",{class:"mdi mdi-twitter"})])])],-1),bs={class:"flex-grow-1"},ps=a("div",{class:"label"},"25%",-1),ms={class:"d-flex align-items-center py-2"},vs=a("div",{class:"flex-shrink-0 me-3"},[a("div",{class:"avatar-xs"},[a("div",{class:"avatar-title bg-light rounded-circle text-muted fs-lg"},[a("i",{class:"mdi mdi-github"})])])],-1),_s={class:"flex-grow-1"},fs=a("div",{class:"label"},"30%",-1),hs=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),xs=a("pre",{class:"language-markup",style:{height:"330px"}},[t(""),a("code",null,`<div class="d-flex align-items-center pb-2">
    <div class="flex-shrink-0 me-3">
        <div class="avatar-xs">
            <div class="avatar-title bg-light rounded-circle text-muted fs-16">
                <i class="mdi mdi-facebook"></i>
            </div>
        </div>
    </div>
    <div class="flex-grow-1">
<b-progress animated :value="15" class="custom-progress progress-label" variant="primary">15%</b-progress>
    </div>
</div>`),t(`

`),a("code",null,`<div class="d-flex align-items-center py-2">
    <div class="flex-shrink-0 me-3">
        <div class="avatar-xs">
            <div class="avatar-title bg-light rounded-circle text-muted fs-16">
                <i class="mdi mdi-twitter"></i>
            </div>
        </div>
    </div>
    <div class="flex-grow-1">
<b-progress animated :value="25" class="custom-progress progress-label" variant="success">25%</b-progress>
    </div>
</div>`),t(`

`),a("code",null,`<div class="d-flex align-items-center py-2">
    <div class="flex-shrink-0 me-3">
        <div class="avatar-xs">
            <div class="avatar-title bg-light rounded-circle text-muted fs-16">
                <i class="mdi mdi-github"></i>
            </div>
        </div>
    </div>
    <div class="flex-grow-1">
<b-progress animated :value="50" class="custom-progress progress-label" variant="info">50%</b-progress>
    </div>
</div>`)],-1),ys=a("p",{class:"text-muted pb-2"},"Example of progress with content wrapped in progress.",-1),ws=a("div",{class:"d-flex"},[a("div",{class:"flex-grow-1"},[a("h6",{class:"mb-0"},[a("b",{class:"text-secondary"},"30%"),t(" Update in progress...")])]),a("div",{class:"flex-shrink-0"},[a("h6",{class:"mb-0"},"1 min left")])],-1),Ps=a("div",{class:"d-flex"},[a("div",{class:"flex-grow-1"},[a("h6",{class:"mb-0"},[a("b",{class:"text-success"},"60%"),t(" Update in progress...")])]),a("div",{class:"flex-shrink-0"},[a("h6",{class:"mb-0"},"45s left")])],-1),ks=a("div",{class:"d-flex"},[a("div",{class:"flex-grow-1"},[a("h6",{class:"mb-0"},[a("b",{class:"text-danger"},"82%"),t(" Update in progress...")])]),a("div",{class:"flex-shrink-0"},[a("h6",{class:"mb-0"},"25s left")])],-1),Ls=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Hs=a("pre",{class:"language-markup",style:{height:"345px"}},[t(""),a("code",null,`<b-card class="bg-light overflow-hidden">
    <b-card no-body>
        <div class="d-flex">
            <div class="flex-grow-1">
                <h6 class="mb-0"><b class="text-secondary">30%</b> Update in progress...</h6>
            </div>
            <div class="flex-shrink-0">
                <h6 class="mb-0">1 min left</h6>
            </div>
        </div>
    </b-card>
<b-progress :value="30" class="custom-progress bg-soft-secondary rounded-0" variant="secondary"></b-progress>
</b-card>`),t(`

`),a("code",null,`<b-card class="bg-light overflow-hidden">
    <b-card no-body>
        <div class="d-flex">
            <div class="flex-grow-1">
                <h6 class="mb-0"><b class="text-success">60%</b> Update in progress...</h6>
            </div>
            <div class="flex-shrink-0">
                <h6 class="mb-0">45s left</h6>
            </div>
        </div>
    </b-card>
<b-progress :value="60" class="custom-progress bg-soft-success rounded-0" variant="success"></b-progress>
</b-card>`),t(`

`),a("code",null,`<b-card class="bg-light overflow-hidden">
    <b-card no-body>
        <div class="d-flex">
            <div class="flex-grow-1">
                <h6 class="mb-0"><b class="text-danger">82%</b> Update in progress...</h6>
            </div>
            <div class="flex-shrink-0">
                <h6 class="mb-0">25s left</h6>
            </div>
        </div>
    </b-card>
<b-progress :value="82" class="custom-progress bg-soft-danger rounded-0" variant="danger"></b-progress>
</b-card>`)],-1),Us=a("p",{class:"text-muted pb-2"},"Here is the example of progress which is represented by steps completion. ",-1),Ms={class:"position-relative m-4"},Ts=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Ss=a("pre",{class:"language-markup"},[t(""),a("code",null,`<div class="position-relative m-4">
    <div class="progress" style="height: 1px;">
        <div class="progress-bar" role="progressbar" style="width: 50%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    <b-button size="sm" variant="primary" class="position-absolute top-0 start-0 translate-middle rounded-pill" style="width: 2rem; height:2rem;">1</b-button>
    <b-button size="sm" variant="primary" class="position-absolute top-0 start-50 translate-middle rounded-pill" style="width: 2rem; height:2rem;">2</b-button>
    <b-button size="sm" variant="light" class="position-absolute top-0 start-100 translate-middlerounded-pill" style="width: 2rem; height:2rem;">3</b-button>
</div>`)],-1),Bs=a("p",{class:"text-muted pb-2"},[t("Use "),a("code",null,"progress-step-arrow "),t("class to create step progress with an arrow.")],-1),zs=a("div",{class:"progress progress-step-arrow progress-info"},[a("div",{class:"progress-bar active",role:"progressbar",style:{width:"100%"},"aria-valuenow":"100","aria-valuemin":"0","aria-valuemax":"100"},"Step 1"),a("div",{class:"progress-bar pending",role:"progressbar",style:{width:"100%"},"aria-valuenow":"30","aria-valuemin":"0","aria-valuemax":"100"}," Step 2"),a("div",{class:"progress-bar",role:"progressbar",style:{width:"100%"},"aria-valuenow":"20","aria-valuemin":"0","aria-valuemax":"100"}," Step 3")],-1),Cs=a("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),As=a("pre",{class:"language-markup"},[t(""),a("code",null,`<b-progress class="progress-step-arrow progress-info">
    <b-progress :value="33" variant="primary" >Step 1 <b-progress >
    <b-progress :value="33" variant="primary" >Step 2 <b-progress >
    <b-progress :value="33" variant="light" >Step 3 <b-progress >
</b-progress>`)],-1);function Es(Ns,Vs,Ds,$s,p,Gs){const m=u("PageHeader"),d=u("b-card-title"),i=u("b-card-header"),l=u("b-progress"),r=u("b-card-body"),n=u("b-card"),c=u("b-col"),g=u("b-row"),o=u("b-progress-bar"),b=u("b-button"),v=u("Layout");return y(),x(v,null,{default:e(()=>[s(m,{title:p.title,items:p.items},null,8,["title","items"]),s(g,null,{default:e(()=>[s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Default Progress")]),_:1})]),_:1}),s(r,null,{default:e(()=>[P,a("div",null,[s(l,{variant:"primary",class:"mb-4",value:0}),s(l,{variant:"primary",class:"mb-4",value:25}),s(l,{variant:"primary",class:"mb-4",value:50}),s(l,{variant:"primary",class:"mb-4",value:75}),s(l,{variant:"primary",value:100})])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[k]),_:1}),s(r,null,{default:e(()=>[L]),_:1})]),_:1})]),_:1}),s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Progress with background color")]),_:1})]),_:1}),s(r,null,{default:e(()=>[H,a("div",null,[s(l,{value:15,variant:"primary",class:"mb-4"}),s(l,{value:25,variant:"success",class:"mb-4"}),s(l,{value:50,variant:"info",class:"mb-4"}),s(l,{value:75,variant:"warning",class:"mb-4"}),s(l,{value:100,variant:"danger"})])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[U]),_:1}),s(r,null,{default:e(()=>[M]),_:1})]),_:1})]),_:1})]),_:1}),s(g,null,{default:e(()=>[s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Progress with Label")]),_:1})]),_:1}),s(r,null,{default:e(()=>[T,s(l,{value:25,variant:"primary",class:"mb-4","show-value":""})]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[S]),_:1}),s(r,null,{default:e(()=>[B]),_:1})]),_:1})]),_:1}),s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Multiple Bars")]),_:1})]),_:1}),s(r,null,{default:e(()=>[z,s(l,null,{default:e(()=>[s(o,{value:15,variant:"primary"}),s(o,{value:30,variant:"success"}),s(o,{value:20,variant:"info"})]),_:1})]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[C]),_:1}),s(r,null,{default:e(()=>[A]),_:1})]),_:1})]),_:1})]),_:1}),s(g,null,{default:e(()=>[s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Height")]),_:1})]),_:1}),s(r,null,{default:e(()=>[E,a("div",null,[a("div",N,[V,s(l,{value:25,class:"progress-sm",variant:"primary"})]),a("div",D,[$,s(l,{value:40,variant:"success"})]),a("div",G,[I,s(l,{value:50,class:"progress-lg",variant:"warning"})]),a("div",null,[j,s(l,{value:70,class:"progress-xl",variant:"danger"})])])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[q]),_:1}),s(r,null,{default:e(()=>[F]),_:1})]),_:1})]),_:1}),s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Striped Progress")]),_:1})]),_:1}),s(r,null,{default:e(()=>[J,a("div",null,[s(l,{striped:"",value:25,class:"mb-4",variant:"primary"}),s(l,{striped:"",value:40,variant:"success"})])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[K]),_:1}),s(r,null,{default:e(()=>[O]),_:1})]),_:1}),s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Animated Striped Progress")]),_:1})]),_:1}),s(r,null,{default:e(()=>[Q,s(l,{striped:"",animated:"",value:75,variant:"primary"})]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[R]),_:1}),s(r,null,{default:e(()=>[W]),_:1})]),_:1})]),_:1})]),_:1}),s(g,null,{default:e(()=>[s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Gradient Progress")]),_:1})]),_:1}),s(r,null,{default:e(()=>[X,a("div",null,[s(l,{class:"mb-4"},{default:e(()=>[s(o,{value:15,variant:"primary",class:"bg-gradient"})]),_:1}),s(l,{class:"mb-4"},{default:e(()=>[s(o,{value:25,variant:"success",class:"bg-gradient"})]),_:1}),s(l,{class:"mb-4"},{default:e(()=>[s(o,{value:50,variant:"info",class:"bg-gradient"})]),_:1}),s(l,{class:"mb-4"},{default:e(()=>[s(o,{value:75,variant:"warning",class:"bg-gradient"})]),_:1}),s(l,null,{default:e(()=>[s(o,{value:100,variant:"danger",class:"bg-gradient"})]),_:1})])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[Y]),_:1}),s(r,null,{default:e(()=>[Z]),_:1})]),_:1})]),_:1}),s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Animated Progress")]),_:1})]),_:1}),s(r,null,{default:e(()=>[ss,a("div",null,[s(l,{class:"animated-progress mb-4"},{default:e(()=>[s(o,{value:15,variant:"primary"})]),_:1}),s(l,{class:"animated-progress mb-4"},{default:e(()=>[s(o,{value:25,variant:"success"})]),_:1}),s(l,{class:"animated-progress mb-4"},{default:e(()=>[s(o,{value:50,variant:"info"})]),_:1}),s(l,{class:"animated-progress mb-4"},{default:e(()=>[s(o,{value:75,variant:"warning"})]),_:1}),s(l,{class:"animated-progress"},{default:e(()=>[s(o,{value:100,variant:"danger"})]),_:1})])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[es]),_:1}),s(r,null,{default:e(()=>[as]),_:1})]),_:1})]),_:1})]),_:1}),s(g,null,{default:e(()=>[s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Custom Progress")]),_:1})]),_:1}),s(r,null,{default:e(()=>[ts,a("div",null,[s(l,{class:"animated-progress custom-progress mb-4"},{default:e(()=>[s(o,{value:15,variant:"primary"})]),_:1}),s(l,{class:"animated-progress custom-progress mb-4"},{default:e(()=>[s(o,{value:25,variant:"success"})]),_:1}),s(l,{class:"animated-progress custom-progress mb-4"},{default:e(()=>[s(o,{value:50,variant:"info"})]),_:1}),s(l,{class:"animated-progress custom-progress mb-4"},{default:e(()=>[s(o,{value:75,variant:"warning"})]),_:1}),s(l,{class:"animated-progress custom-progress mb-4"},{default:e(()=>[s(o,{value:100,variant:"danger"})]),_:1})])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[rs]),_:1}),s(r,null,{default:e(()=>[ls]),_:1})]),_:1})]),_:1}),s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Custom Progress with Label")]),_:1})]),_:1}),s(r,null,{default:e(()=>[os,a("div",null,[a("div",ns,[ds,a("div",is,[s(l,{class:"animated-progress custom-progress progress-label"},{default:e(()=>[s(o,{value:15,variant:"primary"},{default:e(()=>[cs]),_:1})]),_:1})])]),a("div",us,[gs,a("div",bs,[s(l,{class:"animated-progress custom-progress progress-label"},{default:e(()=>[s(o,{value:25,variant:"success"},{default:e(()=>[ps]),_:1})]),_:1})])]),a("div",ms,[vs,a("div",_s,[s(l,{class:"animated-progress custom-progress progress-label"},{default:e(()=>[s(o,{value:30,variant:"info"},{default:e(()=>[fs]),_:1})]),_:1})])])])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[hs]),_:1}),s(r,null,{default:e(()=>[xs]),_:1})]),_:1})]),_:1})]),_:1}),s(g,null,{default:e(()=>[s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Content Progress")]),_:1})]),_:1}),s(r,null,{default:e(()=>[ys,a("div",null,[s(n,{"no-body":"",class:"bg-light overflow-hidden shadow-none"},{default:e(()=>[s(r,null,{default:e(()=>[ws]),_:1}),s(l,{class:"bg-soft-secondary rounded-0"},{default:e(()=>[s(o,{value:30,variant:"secondary"})]),_:1})]),_:1}),s(n,{"no-body":"",class:"bg-light overflow-hidden shadow-none"},{default:e(()=>[s(r,null,{default:e(()=>[Ps]),_:1}),s(l,{class:"bg-soft-success rounded-0"},{default:e(()=>[s(o,{value:60,variant:"success"})]),_:1})]),_:1}),s(n,{"no-body":"",class:"bg-light overflow-hidden shadow-none"},{default:e(()=>[s(r,null,{default:e(()=>[ks]),_:1}),s(l,{class:"bg-soft-danger rounded-0"},{default:e(()=>[s(o,{value:82,variant:"danger"})]),_:1})]),_:1})])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[Ls]),_:1}),s(r,null,{default:e(()=>[Hs]),_:1})]),_:1})]),_:1}),s(c,{xxl:"6"},{default:e(()=>[s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Progress with Steps")]),_:1})]),_:1}),s(r,null,{default:e(()=>[Us,a("div",Ms,[s(l,{style:{"max-height":"1px"}},{default:e(()=>[s(o,{value:50,variant:"primary"})]),_:1}),s(b,{pill:"",variant:"primary",size:"sm",type:"button",class:"position-absolute top-0 start-0 translate-middle",style:{width:"2rem",height:"2rem"}},{default:e(()=>[t("1")]),_:1}),s(b,{pill:"",variant:"primary",size:"sm",type:"button",class:"position-absolute top-0 start-50 translate-middle",style:{width:"2rem",height:"2rem"}},{default:e(()=>[t("2")]),_:1}),s(b,{pill:"",variant:"light",size:"sm",type:"button",class:"position-absolute top-0 start-100 translate-middle",style:{width:"2rem",height:"2rem"}},{default:e(()=>[t("3")]),_:1})])]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[Ts]),_:1}),s(r,null,{default:e(()=>[Ss]),_:1})]),_:1}),s(n,{"no-body":""},{default:e(()=>[s(i,null,{default:e(()=>[s(d,{class:"mb-0"},{default:e(()=>[t("Step Progress with Arrow")]),_:1})]),_:1}),s(r,null,{default:e(()=>[Bs,zs]),_:1}),s(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:e(()=>[Cs]),_:1}),s(r,null,{default:e(()=>[As]),_:1})]),_:1})]),_:1})]),_:1})]),_:1})}const Os=h(w,[["render",Es]]);export{Os as default};
