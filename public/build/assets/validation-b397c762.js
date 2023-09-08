<<<<<<<< HEAD:public/build/assets/validation-cdb8f1d9.js
import{L as x}from"./main-6038df3c.js";import{P}from"./page-header-97d52633.js";import{_ as D,r,i as N,w as l,o as S,a as e,d as n,b as i}from"../js/app2.js";import"./index-0b9ef894.js";import"./avatar-5-a0b2da24.js";const L={data(){return{title:"Forms Validation",items:[{text:"Forms",href:"/"},{text:"Forms Validation",active:!0}],firstName:"Mark",lastName:"Otto",username:"",city:"",state:null,zip:"",agreedToTerms:!1,onSubmit:!1,customValidation:!1}},methods:{submitTooltipForm(){this.onSubmit=!0},submitCustomForm(){this.customValidation=!0}},components:{Layout:x,PageHeader:P}},F=i("label",{for:"validationDefault01",class:"form-label"},"First name",-1),w=i("label",{for:"validationDefault02",class:"form-label"},"Last name",-1),z=i("label",{for:"validationDefaultUsername",class:"form-label"},"Username",-1),H=i("label",{for:"validationDefault03",class:"form-label"},"City",-1),Z=i("label",{for:"validationDefault04",class:"form-label"},"State",-1),A=i("option",{disabled:"",value:""},"Choose...",-1),B=i("option",null,"...",-1),M=i("label",{for:"validationDefault05",class:"form-label"},"Zip",-1),Y=i("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),O=i("pre",{class:"language-markup",style:{height:"352px"}},[n(""),i("code",null,`<b-form @submit="submitForm" class="row g-3">
========
import{L as x}from"./main-1e5cb727.js";import{P}from"./page-header-f500f0b1.js";import{_ as D,r,e as N,w as l,o as S,a as e,d as n,b as i}from"../js/app2.js";import"./index-d8754a1a.js";import"./avatar-5-18a38c58.js";const L={data(){return{title:"Forms Validation",items:[{text:"Forms",href:"/"},{text:"Forms Validation",active:!0}],firstName:"Mark",lastName:"Otto",username:"",city:"",state:null,zip:"",agreedToTerms:!1,onSubmit:!1,customValidation:!1}},methods:{submitTooltipForm(){this.onSubmit=!0},submitCustomForm(){this.customValidation=!0}},components:{Layout:x,PageHeader:P}},F=i("label",{for:"validationDefault01",class:"form-label"},"First name",-1),w=i("label",{for:"validationDefault02",class:"form-label"},"Last name",-1),z=i("label",{for:"validationDefaultUsername",class:"form-label"},"Username",-1),H=i("label",{for:"validationDefault03",class:"form-label"},"City",-1),Z=i("label",{for:"validationDefault04",class:"form-label"},"State",-1),A=i("option",{disabled:"",value:""},"Choose...",-1),B=i("option",null,"...",-1),M=i("label",{for:"validationDefault05",class:"form-label"},"Zip",-1),Y=i("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),O=i("pre",{class:"language-markup",style:{height:"352px"}},[n(""),i("code",null,`<b-form @submit="submitForm" class="row g-3">
>>>>>>>> 69dafff0be88d0d2d522918d1be04f4ab9621a5e:public/build/assets/validation-b397c762.js
  <b-col md="4">
    <label for="validationDefault01" class="form-label">First name</label>
    <b-form-input v-model="firstName" id="validationDefault01" required></b-form-input>
  </b-col>
  <b-col md="4">
    <label for="validationDefault02" class="form-label">Last name</label>
    <b-form-input v-model="lastName" id="validationDefault02" required></b-form-input>
  </b-col>
  <b-col md="4">
    <label for="validationDefaultUsername" class="form-label">Username</label>
    <b-input-group>
      <b-input-group-prepend is-text>@</b-input-group-prepend>
      <b-form-input v-model="username" id="validationDefaultUsername" required></b-form-input>
    </b-input-group>
  </b-col>
  <b-col md="6">
    <label for="validationDefault03" class="form-label">City</label>
    <b-form-input v-model="city" id="validationDefault03" required></b-form-input>
  </b-col>
  <b-col md="3">
    <label for="validationDefault04" class="form-label">State</label>
    <b-form-select v-model="state" id="validationDefault04" required>
      <option disabled value="">Choose...</option>
      <option>...</option>
    </b-form-select>
  </b-col>
  <b-col md="3">
    <label for="validationDefault05" class="form-label">Zip</label>
    <b-form-input v-model="zip" id="validationDefault05" required></b-form-input>
  </b-col>
  <b-col cols="12">
    <b-form-checkbox v-model="agreedToTerms" id="invalidCheck2" required>
      Agree to terms and conditions
    </b-form-checkbox>
  </b-col>
  <b-col cols="12">
    <b-button type="submit" variant="primary">Submit form</b-button>
  </b-col>
</b-form>`)],-1),j=i("label",{for:"validationCustom01",class:"form-label"},"First name",-1),E=i("label",{for:"validationCustom02",class:"form-label"},"Last name",-1),G=i("label",{for:"validationCustomUsername",class:"form-label"},"Username",-1),I=i("label",{for:"validationCustom03",class:"form-label"},"City",-1),J=i("label",{for:"validationCustom04",class:"form-label"},"State",-1),K=i("option",{disabled:"",value:""},"Choose...",-1),Q=i("option",null,"...",-1),R=i("label",{for:"validationCustom05",class:"form-label"},"Zip",-1),W=i("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),X=i("pre",{class:"language-markup",style:{height:"310px"}},[n(""),i("code",null,`<b-form @submit="submitForm" class="row g-3" :validated="true" :novalidate="true">
  <b-col md="4">
    <label for="validationCustom01" class="form-label">First name</label>
    <b-form-input v-model="firstName" id="validationCustom01" required></b-form-input>
    <b-form-invalid-feedback>Please provide a valid first name.</b-form-invalid-feedback>
    <b-form-valid-feedback>Looks good!</b-form-valid-feedback>
  </b-col>
  <b-col md="4">
    <label for="validationCustom02" class="form-label">Last name</label>
    <b-form-input v-model="lastName" id="validationCustom02" required></b-form-input>
    <b-form-invalid-feedback>Please provide a valid last name.</b-form-invalid-feedback>
    <b-form-valid-feedback>Looks good!</b-form-valid-feedback>
  </b-col>
  <b-col md="4">
    <label for="validationCustomUsername" class="form-label">Username</label>
    <b-input-group>
      <b-input-group-prepend is-text>@</b-input-group-prepend>
      <b-form-input v-model="username" id="validationCustomUsername" required></b-form-input>
      <b-form-invalid-feedback>Please choose a username.</b-form-invalid-feedback>
    </b-input-group>
  </b-col>
  <b-col md="6">
    <label for="validationCustom03" class="form-label">City</label>
    <b-form-input v-model="city" id="validationCustom03" required></b-form-input>
    <b-form-invalid-feedback>Please provide a valid city.</b-form-invalid-feedback>
  </b-col>
  <b-col md="3">
    <label for="validationCustom04" class="form-label">State</label>
    <b-form-select v-model="state" id="validationCustom04" required>
      <option disabled value="">Choose...</option>
      <option>...</option>
    </b-form-select>
    <b-form-invalid-feedback>Please select a valid state.</b-form-invalid-feedback>
  </b-col>
  <b-col md="3">
    <label for="validationCustom05" class="form-label">Zip</label>
    <b-form-input v-model="zip" id="validationCustom05" required></b-form-input>
    <b-form-invalid-feedback>Please provide a valid zip.</b-form-invalid-feedback>
  </b-col>
  <b-col cols="12">
    <b-form-checkbox v-model="agreedToTerms" id="invalidCheck" required>
      Agree to terms and conditions
    </b-form-checkbox>
    <b-form-invalid-feedback>You must agree before submitting.</b-form-invalid-feedback>
  </b-col>
  <b-col cols="12">
    <b-button type="submit" variant="primary">Submit form</b-button>
  </b-col>
</b-form>`)],-1),$=i("label",{for:"validationTooltip01",class:"form-label"},"First name",-1),ee=i("label",{for:"validationTooltip02",class:"form-label"},"Last name",-1),le=i("label",{for:"validationTooltipUsername",class:"form-label"},"Username",-1),oe=i("label",{for:"validationTooltip03",class:"form-label"},"City",-1),ae=i("label",{for:"validationTooltip04",class:"form-label"},"State",-1),te=i("option",{disabled:"",value:""},"Choose...",-1),ie=i("option",null,"...",-1),ne=i("label",{for:"validationTooltip05",class:"form-label"},"Zip",-1),de=i("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),re=i("pre",{class:"language-markup",style:{height:"310px"}},[n(""),i("code",null,`<b-form @submit="submitTooltipForm" class="row g-3" :validated="onSubmit" :novalidate="true">
  <b-col md="4" class="position-relative mb-4">
    <label for="validationTooltip01" class="form-label">First name</label>
    <b-form-input v-model="firstName" id="validationTooltip01" required></b-form-input>
    <b-form-valid-feedback :tooltip="true">Looks good!</b-form-valid-feedback>
  </b-col>
  <b-col md="4" class="position-relative mb-4">
    <label for="validationTooltip02" class="form-label">Last name</label>
    <b-form-input v-model="lastName" id="validationTooltip02" required></b-form-input>
    <b-form-valid-feedback :tooltip="true">Looks good!</b-form-valid-feedback>
  </b-col>
  <b-col md="4" class="position-relative mb-4">
    <label for="validationTooltipUsername" class="form-label">Username</label>
    <b-input-group>
      <b-input-group-prepend is-text>@</b-input-group-prepend>
      <b-form-input v-model="username" id="validationTooltipUsername" required></b-form-input>
      <b-form-invalid-feedback :tooltip="true">Please choose a unique and valid username.</b-form-invalid-feedback>
    </b-input-group>
  </b-col>
  <b-col md="6" class="position-relative mb-4">
    <label for="validationTooltip03" class="form-label">City</label>
    <b-form-input v-model="city" id="validationTooltip03" required></b-form-input>
    <b-form-invalid-feedback :tooltip="true">Please provide a valid city.</b-form-invalid-feedback>
  </b-col>
  <b-col md="3" class="position-relative mb-4">
    <label for="validationTooltip04" class="form-label">State</label>
    <b-form-select v-model="state" id="validationTooltip04" required>
      <option disabled value="">Choose...</option>
      <option>...</option>
    </b-form-select>
    <b-form-invalid-feedback :tooltip="true">Please select a valid state.</b-form-invalid-feedback>
  </b-col>
  <b-col md="3" class="position-relative mb-4">
    <label for="validationTooltip05" class="form-label">Zip</label>
    <b-form-input v-model="zip" id="validationTooltip05" required></b-form-input>
    <b-form-invalid-feedback :tooltip="true">Please provide a valid zip.</b-form-invalid-feedback>
  </b-col>
  <b-col cols="12">
    <b-button type="submit" variant="primary">Submit form</b-button>
  </b-col>
</b-form>`)],-1);function se(q,a,me,ue,o,T){const U=r("PageHeader"),f=r("b-card-title"),p=r("b-card-header"),s=r("b-form-input"),d=r("b-col"),c=r("b-input-group-prepend"),v=r("b-input-group"),_=r("b-form-select"),C=r("b-form-checkbox"),g=r("b-button"),V=r("b-form"),u=r("b-card-body"),k=r("b-card"),y=r("b-row"),m=r("b-form-invalid-feedback"),b=r("b-form-valid-feedback"),h=r("Layout");return S(),N(h,null,{default:l(()=>[e(U,{title:o.title,items:o.items},null,8,["title","items"]),e(y,null,{default:l(()=>[e(d,{lg:"12"},{default:l(()=>[e(k,{"no-body":""},{default:l(()=>[e(p,null,{default:l(()=>[e(f,{class:"mb-0"},{default:l(()=>[n("Browser defaults")]),_:1})]),_:1}),e(u,null,{default:l(()=>[e(V,{onSubmit:q.submitForm,class:"row g-3"},{default:l(()=>[e(d,{md:"4"},{default:l(()=>[F,e(s,{modelValue:o.firstName,"onUpdate:modelValue":a[0]||(a[0]=t=>o.firstName=t),id:"validationDefault01",required:""},null,8,["modelValue"])]),_:1}),e(d,{md:"4"},{default:l(()=>[w,e(s,{modelValue:o.lastName,"onUpdate:modelValue":a[1]||(a[1]=t=>o.lastName=t),id:"validationDefault02",required:""},null,8,["modelValue"])]),_:1}),e(d,{md:"4"},{default:l(()=>[z,e(v,null,{default:l(()=>[e(c,{"is-text":""},{default:l(()=>[n("@")]),_:1}),e(s,{modelValue:o.username,"onUpdate:modelValue":a[2]||(a[2]=t=>o.username=t),id:"validationDefaultUsername",required:""},null,8,["modelValue"])]),_:1})]),_:1}),e(d,{md:"6"},{default:l(()=>[H,e(s,{modelValue:o.city,"onUpdate:modelValue":a[3]||(a[3]=t=>o.city=t),id:"validationDefault03",required:""},null,8,["modelValue"])]),_:1}),e(d,{md:"3"},{default:l(()=>[Z,e(_,{modelValue:o.state,"onUpdate:modelValue":a[4]||(a[4]=t=>o.state=t),id:"validationDefault04",required:""},{default:l(()=>[A,B]),_:1},8,["modelValue"])]),_:1}),e(d,{md:"3"},{default:l(()=>[M,e(s,{modelValue:o.zip,"onUpdate:modelValue":a[5]||(a[5]=t=>o.zip=t),id:"validationDefault05",required:""},null,8,["modelValue"])]),_:1}),e(d,{cols:"12"},{default:l(()=>[e(C,{modelValue:o.agreedToTerms,"onUpdate:modelValue":a[6]||(a[6]=t=>o.agreedToTerms=t),id:"invalidCheck2",required:""},{default:l(()=>[n(" Agree to terms and conditions ")]),_:1},8,["modelValue"])]),_:1}),e(d,{cols:"12"},{default:l(()=>[e(g,{type:"submit",variant:"primary"},{default:l(()=>[n("Submit form")]),_:1})]),_:1})]),_:1},8,["onSubmit"])]),_:1}),e(u,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:l(()=>[Y]),_:1}),e(u,null,{default:l(()=>[O]),_:1})]),_:1})]),_:1})]),_:1}),e(y,null,{default:l(()=>[e(d,{lg:"12"},{default:l(()=>[e(k,{"no-body":""},{default:l(()=>[e(p,null,{default:l(()=>[e(f,{class:"mb-0"},{default:l(()=>[n("Custom Styles")]),_:1})]),_:1}),e(u,null,{default:l(()=>[e(V,{onSubmit:T.submitCustomForm,class:"row g-3",validated:o.customValidation,novalidate:!0},{default:l(()=>[e(d,{md:"4"},{default:l(()=>[j,e(s,{modelValue:o.firstName,"onUpdate:modelValue":a[7]||(a[7]=t=>o.firstName=t),id:"validationCustom01",required:""},null,8,["modelValue"]),e(m,null,{default:l(()=>[n("Please provide a valid first name.")]),_:1}),e(b,null,{default:l(()=>[n("Looks good!")]),_:1})]),_:1}),e(d,{md:"4"},{default:l(()=>[E,e(s,{modelValue:o.lastName,"onUpdate:modelValue":a[8]||(a[8]=t=>o.lastName=t),id:"validationCustom02",required:""},null,8,["modelValue"]),e(m,null,{default:l(()=>[n("Please provide a valid last name.")]),_:1}),e(b,null,{default:l(()=>[n("Looks good!")]),_:1})]),_:1}),e(d,{md:"4"},{default:l(()=>[G,e(v,null,{default:l(()=>[e(c,{"is-text":""},{default:l(()=>[n("@")]),_:1}),e(s,{modelValue:o.username,"onUpdate:modelValue":a[9]||(a[9]=t=>o.username=t),id:"validationCustomUsername",required:""},null,8,["modelValue"]),e(m,null,{default:l(()=>[n("Please choose a username.")]),_:1})]),_:1})]),_:1}),e(d,{md:"6"},{default:l(()=>[I,e(s,{modelValue:o.city,"onUpdate:modelValue":a[10]||(a[10]=t=>o.city=t),id:"validationCustom03",required:""},null,8,["modelValue"]),e(m,null,{default:l(()=>[n("Please provide a valid city.")]),_:1})]),_:1}),e(d,{md:"3"},{default:l(()=>[J,e(_,{modelValue:o.state,"onUpdate:modelValue":a[11]||(a[11]=t=>o.state=t),id:"validationCustom04",required:""},{default:l(()=>[K,Q]),_:1},8,["modelValue"]),e(m,null,{default:l(()=>[n("Please select a valid state.")]),_:1})]),_:1}),e(d,{md:"3"},{default:l(()=>[R,e(s,{modelValue:o.zip,"onUpdate:modelValue":a[12]||(a[12]=t=>o.zip=t),id:"validationCustom05",required:""},null,8,["modelValue"]),e(m,null,{default:l(()=>[n("Please provide a valid zip.")]),_:1})]),_:1}),e(d,{cols:"12"},{default:l(()=>[e(C,{modelValue:o.agreedToTerms,"onUpdate:modelValue":a[13]||(a[13]=t=>o.agreedToTerms=t),id:"invalidCheck",required:""},{default:l(()=>[n(" Agree to terms and conditions ")]),_:1},8,["modelValue"]),e(m,null,{default:l(()=>[n("You must agree before submitting.")]),_:1})]),_:1}),e(d,{cols:"12"},{default:l(()=>[e(g,{type:"submit",variant:"primary"},{default:l(()=>[n("Submit form")]),_:1})]),_:1})]),_:1},8,["onSubmit","validated"])]),_:1}),e(u,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:l(()=>[W]),_:1}),e(u,null,{default:l(()=>[X]),_:1})]),_:1})]),_:1}),e(y,null,{default:l(()=>[e(d,{lg:"12"},{default:l(()=>[e(k,{"no-body":""},{default:l(()=>[e(p,null,{default:l(()=>[e(f,{class:"mb-0"},{default:l(()=>[n("Tooltips")]),_:1})]),_:1}),e(u,null,{default:l(()=>[e(V,{onSubmit:T.submitTooltipForm,class:"row g-3",validated:o.onSubmit,novalidate:!0},{default:l(()=>[e(d,{md:"4",class:"position-relative mb-4"},{default:l(()=>[$,e(s,{modelValue:o.firstName,"onUpdate:modelValue":a[14]||(a[14]=t=>o.firstName=t),id:"validationTooltip01",required:""},null,8,["modelValue"]),e(b,{tooltip:!0},{default:l(()=>[n("Looks good!")]),_:1})]),_:1}),e(d,{md:"4",class:"position-relative mb-4"},{default:l(()=>[ee,e(s,{modelValue:o.lastName,"onUpdate:modelValue":a[15]||(a[15]=t=>o.lastName=t),id:"validationTooltip02",required:""},null,8,["modelValue"]),e(b,{tooltip:!0},{default:l(()=>[n("Looks good!")]),_:1})]),_:1}),e(d,{md:"4",class:"position-relative mb-4"},{default:l(()=>[le,e(v,null,{default:l(()=>[e(c,{"is-text":""},{default:l(()=>[n("@")]),_:1}),e(s,{modelValue:o.username,"onUpdate:modelValue":a[16]||(a[16]=t=>o.username=t),id:"validationTooltipUsername",required:""},null,8,["modelValue"]),e(m,{tooltip:!0},{default:l(()=>[n("Please choose a unique and valid username.")]),_:1})]),_:1})]),_:1}),e(d,{md:"6",class:"position-relative mb-4"},{default:l(()=>[oe,e(s,{modelValue:o.city,"onUpdate:modelValue":a[17]||(a[17]=t=>o.city=t),id:"validationTooltip03",required:""},null,8,["modelValue"]),e(m,{tooltip:!0},{default:l(()=>[n("Please provide a valid city.")]),_:1})]),_:1}),e(d,{md:"3",class:"position-relative mb-4"},{default:l(()=>[ae,e(_,{modelValue:o.state,"onUpdate:modelValue":a[18]||(a[18]=t=>o.state=t),id:"validationTooltip04",required:""},{default:l(()=>[te,ie]),_:1},8,["modelValue"]),e(m,{tooltip:!0},{default:l(()=>[n("Please select a valid state.")]),_:1})]),_:1}),e(d,{md:"3",class:"position-relative mb-4"},{default:l(()=>[ne,e(s,{modelValue:o.zip,"onUpdate:modelValue":a[19]||(a[19]=t=>o.zip=t),id:"validationTooltip05",required:""},null,8,["modelValue"]),e(m,{tooltip:!0},{default:l(()=>[n("Please provide a valid zip.")]),_:1})]),_:1}),e(d,{cols:"12"},{default:l(()=>[e(g,{type:"submit",variant:"primary"},{default:l(()=>[n("Submit form")]),_:1})]),_:1})]),_:1},8,["onSubmit","validated"])]),_:1}),e(u,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:l(()=>[de]),_:1}),e(u,null,{default:l(()=>[re]),_:1})]),_:1})]),_:1})]),_:1})]),_:1})]),_:1})}const _e=D(L,[["render",se]]);export{_e as default};
