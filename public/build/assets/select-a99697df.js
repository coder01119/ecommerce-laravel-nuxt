<<<<<<<< HEAD:public/build/assets/select-216779f9.js
import{L as v}from"./main-6038df3c.js";import{P as h}from"./page-header-97d52633.js";import"./prism-ca2db7c1.js";import{_ as g,r as c,i as x,w as l,o as T,a as t,d as s,b as e}from"../js/app2.js";import"./index-0b9ef894.js";import"./avatar-5-a0b2da24.js";const V={data(){return{title:"Form Select",items:[{text:"Forms",href:"/"},{text:"Form Select",active:!0}],defaultSelected1:null,defaultSelected2:null,defaultSelected3:null,selectedMulti:null,selectedMulti1:null,selectedSm:null,selectedMd:null,selectedLg:null}},components:{Layout:v,PageHeader:h}},w=e("p",{class:"text-muted"},[s("Use "),e("code",null,"<select>"),s(" attribute with numerous options to show value with choice's option.")],-1),O=e("option",{value:null},"Select your Status",-1),S=e("option",{value:"1"},"Declined Payment",-1),y=e("option",{value:"2"},"Delivery Error",-1),D=e("option",{value:"3"},"Wrong Amount",-1),M=e("option",{value:null},"Search for services",-1),U=e("option",{value:"1"},"Information Architecture",-1),z=e("option",{value:"2"},"UI/UX Design",-1),L=e("option",{value:"3"},"Back End Development",-1),P=e("option",{value:null},"Open this select menu (Disabled)",-1),k=e("option",{value:"1"},"One",-1),F=e("option",{value:"2"},"Two",-1),H=e("option",{value:"3"},"Three",-1),B=e("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),A=e("pre",{class:"language-markup",style:{height:"250px"}},[s(""),e("code",null,`<b-form-select v-model="selected" class="mb-3" aria-label="Default select example">
========
import{L as v}from"./main-1e5cb727.js";import{P as h}from"./page-header-f500f0b1.js";import"./prism-4142ed99.js";import{_ as g,r as c,e as x,w as l,o as T,a as t,d as s,b as e}from"../js/app2.js";import"./index-d8754a1a.js";import"./avatar-5-18a38c58.js";const V={data(){return{title:"Form Select",items:[{text:"Forms",href:"/"},{text:"Form Select",active:!0}],defaultSelected1:null,defaultSelected2:null,defaultSelected3:null,selectedMulti:null,selectedMulti1:null,selectedSm:null,selectedMd:null,selectedLg:null}},components:{Layout:v,PageHeader:h}},w=e("p",{class:"text-muted"},[s("Use "),e("code",null,"<select>"),s(" attribute with numerous options to show value with choice's option.")],-1),O=e("option",{value:null},"Select your Status",-1),S=e("option",{value:"1"},"Declined Payment",-1),y=e("option",{value:"2"},"Delivery Error",-1),D=e("option",{value:"3"},"Wrong Amount",-1),M=e("option",{value:null},"Search for services",-1),U=e("option",{value:"1"},"Information Architecture",-1),z=e("option",{value:"2"},"UI/UX Design",-1),L=e("option",{value:"3"},"Back End Development",-1),P=e("option",{value:null},"Open this select menu (Disabled)",-1),k=e("option",{value:"1"},"One",-1),F=e("option",{value:"2"},"Two",-1),H=e("option",{value:"3"},"Three",-1),B=e("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),A=e("pre",{class:"language-markup",style:{height:"250px"}},[s(""),e("code",null,`<b-form-select v-model="selected" class="mb-3" aria-label="Default select example">
>>>>>>>> 69dafff0be88d0d2d522918d1be04f4ab9621a5e:public/build/assets/select-a99697df.js
  <option :value="null">Select your Status</option>
  <option value="1">Declined Payment</option>
  <option value="2">Delivery Error</option>
  <option value="3">Wrong Amount</option>
</b-form-select>`),s(`
`),e("code",null,`
<b-form-select v-model="selected" class="rounded-pill mb-3" aria-label="Default select example">
  <option :value="null">Search for services</option>
  <option value="1">Information Architecture</option>
  <option value="2">UI/UX Design</option>
  <option value="3">Back End Development</option>
</b-form-select>`),s(`
`),e("code",null,`
<b-form-select v-model="selected" class="mb-3" aria-label="Disabled select example" disabled>
  <option :value="null">Open this select menu (Disabled)</option>
  <option value="1">One</option>
  <option value="2">Two</option>
  <option value="3">Three</option>
</b-form-select>`)],-1),E=e("p",{class:"text-muted"},[s("Use "),e("code",null,"multiple"),s(" attribute to select multiple values and "),e("code",null,'select-size="your value"'),s(" attribute to show a number of choice option within a select area. ")],-1),I=e("option",{value:null},"Open this select menu (multiple select option)",-1),N=e("option",{value:"1"},"One",-1),C=e("option",{value:"2"},"Two",-1),W=e("option",{value:"3"},"Three",-1),X=e("option",{value:null},"Open this select menu (select menu size)",-1),q=e("option",{value:"1"},"One",-1),j=e("option",{value:"2"},"Two",-1),G=e("option",{value:"3"},"Three",-1),J=e("option",{value:"4"},"Four",-1),K=e("option",{value:"5"},"Five",-1),Q=e("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),R=e("pre",{class:"language-markup",style:{height:"250px"}},[s(""),e("code",null,`<b-form-select v-model="selectedMulti" multiple aria-label="multiple select example">
  <b-form-select-option :value="null">Open this select menu (multiple select option)</b-form-select-option>
  <b-form-select-option value="1">One</b-form-select-option>
  <b-form-select-option value="2">Two</b-form-select-option>
  <b-form-select-option value="3">Three</b-form-select-option>
</b-form-select>`),s(`

`),e("code",null,`<b-form-select v-model="selectedMulti" multiple :select-size="3" aria-label="size 3 select example">
  <b-form-select-option :value="null">Open this select menu (select menu size)</b-form-select-option>
  <b-form-select-option value="1">One</b-form-select-option>
  <b-form-select-option value="2">Two</b-form-select-option>
  <b-form-select-option value="3">Three</b-form-select-option>
  <b-form-select-option value="4">Four</b-form-select-option>
  <b-form-select-option value="5">Five</b-form-select-option>
</b-form-select>`)],-1),Y=e("h4",{class:"card-title mb-0"},"Select Size",-1),Z=e("p",{class:"text-muted"},[s("Use "),e("code",null,"form-select-sm"),s(" class to set small select size and "),e("code",null,"form-select-lg"),s(" class to form-select class to set large select size. No such class is required for default select size. ")],-1),$=e("option",{value:null},"Open this select menu",-1),ee=e("option",{value:"1"},"One",-1),le=e("option",{value:"2"},"Two",-1),te=e("option",{value:"3"},"Three",-1),oe=e("option",{value:null},"Open this select menu",-1),se=e("option",{value:"1"},"One",-1),ne=e("option",{value:"2"},"Two",-1),ae=e("option",{value:"3"},"Three",-1),ie=e("option",{value:null},"Open this select menu",-1),ue=e("option",{value:"1"},"One",-1),ce=e("option",{value:"2"},"Two",-1),de=e("option",{value:"3"},"Three",-1),me=e("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),re=e("pre",{class:"language-markup",style:{height:"275px"}},[s(""),e("code",null,`<b-form-select v-model="selected" class="form-select-sm" aria-label=".form-select-sm example">
  <b-form-select-option :value="null">Open this select menu</b-form-select-option>
  <b-form-select-option value="1">One</b-form-select-option>
  <b-form-select-option value="2">Two</b-form-select-option>
  <b-form-select-option value="3">Three</b-form-select-option>
</b-form-select>`),s(`

`),e("code",null,`<b-form-select v-model="selected" aria-label=".form-select-sm example">
  <b-form-select-option :value="null">Open this select menu</b-form-select-option>
  <b-form-select-option value="1">One</b-form-select-option>
  <b-form-select-option value="2">Two</b-form-select-option>
  <b-form-select-option value="3">Three</b-form-select-option>
</b-form-select>`),s(`

`),e("code",null,`<b-form-select v-model="selected" class="form-select-lg" aria-label=".form-select-lg example">
  <b-form-select-option :value="null">Open this select menu</b-form-select-option>
  <b-form-select-option value="1">One</b-form-select-option>
  <b-form-select-option value="2">Two</b-form-select-option>
  <b-form-select-option value="3">Three</b-form-select-option>
</b-form-select>`)],-1);function pe(fe,n,_e,be,o,ve){const _=c("PageHeader"),f=c("b-card-title"),r=c("b-card-header"),d=c("b-form-select"),i=c("b-col"),m=c("b-row"),u=c("b-card-body"),p=c("b-card"),b=c("Layout");return T(),x(b,null,{default:l(()=>[t(_,{title:o.title,items:o.items},null,8,["title","items"]),t(m,null,{default:l(()=>[t(i,{lg:"12"},{default:l(()=>[t(p,{"no-body":""},{default:l(()=>[t(r,{class:"align-items-center d-flex"},{default:l(()=>[t(f,{class:"mb-0 flex-grow-1"},{default:l(()=>[s("Default Select")]),_:1})]),_:1}),t(u,null,{default:l(()=>[w,t(m,null,{default:l(()=>[t(i,{lg:"6"},{default:l(()=>[t(d,{modelValue:o.defaultSelected1,"onUpdate:modelValue":n[0]||(n[0]=a=>o.defaultSelected1=a),class:"mb-3","aria-label":"Default select example"},{default:l(()=>[O,S,y,D]),_:1},8,["modelValue"])]),_:1}),t(i,{lg:"6"},{default:l(()=>[t(d,{modelValue:o.defaultSelected2,"onUpdate:modelValue":n[1]||(n[1]=a=>o.defaultSelected2=a),class:"rounded-pill mb-3","aria-label":"Default select example"},{default:l(()=>[M,U,z,L]),_:1},8,["modelValue"])]),_:1}),t(i,{lg:"6"},{default:l(()=>[t(d,{modelValue:o.defaultSelected3,"onUpdate:modelValue":n[2]||(n[2]=a=>o.defaultSelected3=a),class:"mb-3","aria-label":"Disabled select example",disabled:""},{default:l(()=>[P,k,F,H]),_:1},8,["modelValue"])]),_:1})]),_:1})]),_:1}),t(u,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:l(()=>[B]),_:1}),t(u,null,{default:l(()=>[A]),_:1})]),_:1})]),_:1})]),_:1}),t(m,null,{default:l(()=>[t(i,{lg:"12"},{default:l(()=>[t(p,{"no-body":""},{default:l(()=>[t(r,null,{default:l(()=>[t(f,{class:"mb-lg-0"},{default:l(()=>[s("Menu Size")]),_:1})]),_:1}),t(u,null,{default:l(()=>[E,t(m,{class:"gy-4"},{default:l(()=>[t(i,{lg:"6"},{default:l(()=>[t(d,{modelValue:o.selectedMulti,"onUpdate:modelValue":n[3]||(n[3]=a=>o.selectedMulti=a),multiple:"","aria-label":"multiple select example"},{default:l(()=>[I,N,C,W]),_:1},8,["modelValue"])]),_:1}),t(i,{lg:"6"},{default:l(()=>[t(d,{modelValue:o.selectedMulti1,"onUpdate:modelValue":n[4]||(n[4]=a=>o.selectedMulti1=a),multiple:"","select-size":3,"aria-label":"size 3 select example"},{default:l(()=>[X,q,j,G,J,K]),_:1},8,["modelValue"])]),_:1})]),_:1})]),_:1}),t(u,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:l(()=>[Q]),_:1}),t(u,null,{default:l(()=>[R]),_:1})]),_:1})]),_:1})]),_:1}),t(m,null,{default:l(()=>[t(i,{lg:"12"},{default:l(()=>[t(p,{"no-body":""},{default:l(()=>[t(r,null,{default:l(()=>[Y]),_:1}),t(u,null,{default:l(()=>[Z,t(m,{class:"align-items-center g-3"},{default:l(()=>[t(i,{lg:"4"},{default:l(()=>[t(d,{modelValue:o.selectedSm,"onUpdate:modelValue":n[5]||(n[5]=a=>o.selectedSm=a),class:"form-select-sm","aria-label":".form-select-sm example"},{default:l(()=>[$,ee,le,te]),_:1},8,["modelValue"])]),_:1}),t(i,{lg:"4"},{default:l(()=>[t(d,{modelValue:o.selectedMd,"onUpdate:modelValue":n[6]||(n[6]=a=>o.selectedMd=a),"aria-label":".form-select-sm example"},{default:l(()=>[oe,se,ne,ae]),_:1},8,["modelValue"])]),_:1}),t(i,{lg:"4"},{default:l(()=>[t(d,{modelValue:o.selectedLg,"onUpdate:modelValue":n[7]||(n[7]=a=>o.selectedLg=a),class:"form-select-lg","aria-label":".form-select-lg example"},{default:l(()=>[ie,ue,ce,de]),_:1},8,["modelValue"])]),_:1})]),_:1})]),_:1}),t(u,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:l(()=>[me]),_:1}),t(u,null,{default:l(()=>[re]),_:1})]),_:1})]),_:1})]),_:1})]),_:1})}const Oe=g(V,[["render",pe]]);export{Oe as default};
