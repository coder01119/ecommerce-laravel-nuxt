<<<<<<<< HEAD:public/build/assets/checkboxs-radios-d33ae2f9.js
import{L as g}from"./main-6038df3c.js";import{P as w}from"./page-header-97d52633.js";import"./prism-ca2db7c1.js";import{_ as v,r as b,i as C,w as o,o as R,a as e,d as c,b as l}from"../js/app2.js";import"./index-0b9ef894.js";import"./avatar-5-a0b2da24.js";const y={data(){return{title:"Checkboxs & Radios",items:[{text:"Forms",href:"/"},{text:"Checkboxs & Radios",active:!0}],checkbox1:!1,checkbox2:!0,checkbox21:!0,checkbox22:!0,checkbox23:!0,checkbox24:!0,checkbox25:!0,checkbox26:!0,checkbox27:!0,checkbox28:!0,checkbox29:!0,checkbox30:!0,checkbox31:!0,checkbox32:!0,checkbox33:!0,checkbox3:!1,checkbox4:!0,checkbox5:!0,checkbox6:!0,checkbox7:null,radio1:"default",radio2:"disabled",radio3:"right",colorRadio:null}},components:{Layout:g,PageHeader:w}},V=l("p",{class:"text-muted fw-medium"},"Default Checkbox",-1),S=l("p",{class:"text-muted"},[c("Use "),l("code",null,'type="checkbox"'),c(" attribute to set a checkbox and add "),l("code",null,"checked"),c(" attribute to set a checkbox checked by default. ")],-1),D={class:"mt-4 mt-md-0"},U=l("p",{class:"text-muted fw-medium"},"Disabled Checkbox",-1),O=l("p",{class:"text-muted"},[c("Use "),l("code",null,"disabled"),c(" attribute to set a checkbox disabled and add "),l("code",null,"checked"),c(" attribute to set a checkbox checked by default. ")],-1),P={class:"mt-4 mt-md-0"},W=l("p",{class:"text-muted fw-medium"},"Checkbox Right",-1),z=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-right"),c(" class to form-check class to set a checkbox on the right side.")],-1),L={class:"mt-3"},I=l("p",{class:"text-muted fw-medium"},"Indeterminate",-1),H=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),T=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Base Example -->
========
import{L as g}from"./main-1e5cb727.js";import{P as w}from"./page-header-f500f0b1.js";import"./prism-4142ed99.js";import{_ as v,r as b,e as C,w as o,o as R,a as e,d as c,b as l}from"../js/app2.js";import"./index-d8754a1a.js";import"./avatar-5-18a38c58.js";const y={data(){return{title:"Checkboxs & Radios",items:[{text:"Forms",href:"/"},{text:"Checkboxs & Radios",active:!0}],checkbox1:!1,checkbox2:!0,checkbox21:!0,checkbox22:!0,checkbox23:!0,checkbox24:!0,checkbox25:!0,checkbox26:!0,checkbox27:!0,checkbox28:!0,checkbox29:!0,checkbox30:!0,checkbox31:!0,checkbox32:!0,checkbox33:!0,checkbox3:!1,checkbox4:!0,checkbox5:!0,checkbox6:!0,checkbox7:null,radio1:"default",radio2:"disabled",radio3:"right",colorRadio:null}},components:{Layout:g,PageHeader:w}},V=l("p",{class:"text-muted fw-medium"},"Default Checkbox",-1),S=l("p",{class:"text-muted"},[c("Use "),l("code",null,'type="checkbox"'),c(" attribute to set a checkbox and add "),l("code",null,"checked"),c(" attribute to set a checkbox checked by default. ")],-1),D={class:"mt-4 mt-md-0"},U=l("p",{class:"text-muted fw-medium"},"Disabled Checkbox",-1),O=l("p",{class:"text-muted"},[c("Use "),l("code",null,"disabled"),c(" attribute to set a checkbox disabled and add "),l("code",null,"checked"),c(" attribute to set a checkbox checked by default. ")],-1),P={class:"mt-4 mt-md-0"},W=l("p",{class:"text-muted fw-medium"},"Checkbox Right",-1),z=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-right"),c(" class to form-check class to set a checkbox on the right side.")],-1),L={class:"mt-3"},I=l("p",{class:"text-muted fw-medium"},"Indeterminate",-1),H=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),T=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Base Example -->
>>>>>>>> 69dafff0be88d0d2d522918d1be04f4ab9621a5e:public/build/assets/checkboxs-radios-829ad3bb.js
<b-form-group>
  <b-form-checkbox v-model="checkbox1" id="formCheck1">Default checkbox</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group>
  <b-form-checkbox v-model="checkbox2" id="formCheck2">Checked checkbox</b-form-checkbox>
</b-form-group>
`),c(`
`),l("code",null,`<!-- Disabled Checkbox -->
<div>
  <b-form-group class="form-check-right">
    <b-form-checkbox v-model="checkbox3" id="flexCheckDisabled" disabled>Disabled
      checkbox</b-form-checkbox>
  </b-form-group>
</div>`),c(`
`),l("code",null,`
<div>
  <b-form-group class="form-check-right">
    <b-form-checkbox v-model="checkbox4" id="flexCheckCheckedDisabled" disabled>Disabled checked
      checkbox</b-form-checkbox>
  </b-form-group>
</div>
`),c(`
`),l("code",null,`<!-- Form Checkbox Right -->
<b-form-group class="form-check-right">
  <b-form-checkbox v-model="checkbox5" id="formCheckboxRight1">Form Radio Right</b-form-checkbox>
</b-form-group>
`),c(`
`),l("code",null,`
<div>
  <b-form-group class="form-check-right">
    <b-form-checkbox v-model="checkbox6" id="flexCheckCheckedRightDisabled" disabled>Disabled checked
      checkbox</b-form-checkbox>
  </b-form-group>
</div>
`)],-1),M=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-"),c(" class with below-mentioned color variation to set a color checkbox.")],-1),B={class:"mt-4 mt-md-0"},F=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-outline"),c(" class and "),l("code",null,"form-check-"),c(" class with below-mentioned color variation to set a color checkbox with outline.")],-1),N=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),q=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Custom Checkboxes Color -->
  <b-form-group class="form-check-primary">
  <b-form-checkbox v-model="checkbox2" id="formCheck6">Checkbox Primary</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-secondary">
  <b-form-checkbox v-model="checkbox2" id="formCheck7">Checkbox Secondary</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-success">
  <b-form-checkbox v-model="checkbox2" id="formCheck8">Checkbox Success</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-warning">
  <b-form-checkbox v-model="checkbox2" id="formCheck9">Checkbox Warning</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-danger">
  <b-form-checkbox v-model="checkbox2" id="formCheck10">Checkbox Danger</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-info">
  <b-form-checkbox v-model="checkbox2" id="formCheck11">Checkbox Info</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-dark">
  <b-form-checkbox v-model="checkbox2" id="formCheck12">Checkbox Dark</b-form-checkbox>
</b-form-group>`),c(`

`),l("code",null,`<!-- Custom Outline Checkboxes -->
<b-form-group class="form-check-outline form-check-primary">
  <b-form-checkbox v-model="checkbox2" id="formCheck13" class="form-check-outline form-check-primary">Checkbox Outline Primary</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-outline form-check-secondary">
  <b-form-checkbox v-model="checkbox2" id="formCheck14" class="form-check-outline form-check-secondary">Checkbox Outline Secondary</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-outline form-check-success">
  <b-form-checkbox v-model="checkbox2" id="formCheck15" class="form-check-outline form-check-success">Checkbox Outline Success</b-form-checkbox>
</b-form-group>`),c(`     
`),l("code",null,`
  <b-form-group class="form-check-outline form-check-warning">
  <b-form-checkbox v-model="checkbox2" id="formCheck16" class="form-check-outline form-check-warning">Checkbox Outline Warning</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-outline form-check-danger">
  <b-form-checkbox v-model="checkbox2" id="formCheck17" class="form-check-outline form-check-danger">Checkbox Outline Danger</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-outline form-check-info">
  <b-form-checkbox v-model="checkbox2" id="formCheck18" class="form-check-outline form-check-info">Checkbox Outline Info</b-form-checkbox>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-check-outline form-check-dark">
  <b-form-checkbox v-model="checkbox2" id="formCheck19" class="form-check-outline form-check-dark">Checkbox Outline Dark</b-form-checkbox>
</b-form-group>`)],-1),E=l("p",{class:"text-muted fw-medium"},"Default Radios",-1),j=l("p",{class:"text-muted"},[c("Use "),l("code",null,'type="radio"'),c(" attribute to set a radio button and add "),l("code",null,"checked"),c(" attribute to set a radio checked by default. ")],-1),A={class:"mt-4 mt-md-0"},G=l("p",{class:"text-muted fw-medium"},"Disabled Radios",-1),J=l("p",{class:"text-muted"},[c("Use "),l("code",null,"disabled"),c(" attribute to set a radio button disabled and add "),l("code",null,"checked"),c(" attribute to set a radio checked by default. ")],-1),K={class:"mt-4 mt-md-0"},Q=l("p",{class:"text-muted fw-medium"},"Radio Right",-1),X=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-right"),c(" class to form-check class to set a radio button on the right side.")],-1),Y=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Z=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Base Radios -->
<b-form-group>
  <b-form-radio v-model="radio1" value="default" name="flexRadioDefault" id="flexRadioDefault1">Default radio</b-form-radio>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group>
  <b-form-radio v-model="radio1" value="checked" name="flexRadioDefault" id="flexRadioDefault2">Default checked radio</b-form-radio>
</b-form-group>`),c(`

`),l("code",null,`<!-- Disabled Radios -->
<b-form-group>
  <b-form-radio v-model="radio2" value="disabled" name="flexRadioDisabled" id="flexRadioDisabled" disabled>Disabled radio</b-form-radio>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group>
  <b-form-radio v-model="radio2" value="checked-disabled" name="flexRadioDisabled" id="flexRadioCheckedDisabled" disabled>Disabled checked radio</b-form-radio>
</b-form-group>`),c(`

`),l("code",null,`<!-- Form Radio Right -->
<b-form-group>
  <b-form-radio v-model="radio3" value="right" name="formradioRight" id="formradioRight1" class="form-check-right">Form Radio Right</b-form-radio>
</b-form-group>`),c(`
`),l("code",null,`
  <b-form-group>
  <b-form-radio v-model="radio3" value="checked-disabled" name="formradioRight" id="flexCheckCheckedDisabled2" class="form-check-right" disabled>Disabled checked radio</b-form-radio>
</b-form-group>`)],-1),$=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-"),c(" class with below-mentioned color variation to set a color radio.")],-1),ee=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),oe=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Custom Radio Color -->
<b-form-group class="form-radio-sucess">
  <b-form-radio v-model="colorRadio" value="null" name="formradiocolor1" id="formradioRight5" class="form-radio-primary">Radio Primary</b-form-radio>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-radio-sucess">
  <b-form-radio v-model="colorRadio" value="null" name="formradiocolor2" id="formradioRight6" class="form-radio-secondary">Radio Secondary</b-form-radio>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-radio-sucess">
  <b-form-radio v-model="colorRadio" value="null" name="formradiocolor3" id="formradioRight7" class="form-radio-success">Radio Success</b-form-radio>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-radio-sucess">
  <b-form-radio v-model="colorRadio" value="null" name="formradiocolor4" id="formradioRight8" class="form-radio-warning">Radio Warning</b-form-radio>
</b-form-group>`),c(`
`),l("code",null,`
<b-form-group class="form-radio-sucess">
  <b-form-radio v-model="colorRadio" value="null" name="formradiocolor6" id="formradioRight10" class="form-radio-info">Radio Info</b-form-radio>
</b-form-group>
`),c(`
`),l("code",null,`
<b-form-group class="form-radio-sucess">
  <b-form-radio v-model="colorRadio" value="null" name="formradiocolor7" id="formradioRight11" class="form-radio-dark">Radio Dark</b-form-radio>
</b-form-group>`)],-1),le=l("p",{class:"text-muted fw-medium"},"Default Switches",-1),ce=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-switch"),c(" class to form-check class to set a switch and add "),l("code",null,"checked"),c(" attribute to set a switch checked by default. ")],-1),de={class:"mt-4 mt-md-0"},ie=l("p",{class:"text-muted fw-medium"},"Disabled Switches",-1),te=l("p",{class:"text-muted"},[c("Use "),l("code",null,"disabled"),c(" attribute to set a radio button disabled and add "),l("code",null,"checked"),c(" attribute to set a switch checked by default. ")],-1),ne={class:"mt-4 mt-md-0"},ae=l("p",{class:"text-muted fw-medium"},"Switch Right",-1),se=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-right"),c(" class to form-check class to set a switch button on the right side.")],-1),re={class:"mt-3"},ue=l("p",{class:"text-muted fw-medium"},"Switch sizes",-1),me=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-switch-md"),c(" class to set a medium size switch button and "),l("code",null,"form-switch-lg"),c(" class to form-check class to set a large size switch button respectively. No such class is required for small size switch button. ")],-1),be={class:"mb-3"},he={class:"mb-3"},fe={class:"mb-3"},ke=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),xe=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Base Switchs -->
<b-form-checkbox id="flexSwitchCheckDefault" switch inline>
  Default switch input
</b-form-checkbox>

<b-form-checkbox id="flexSwitchCheckChecked" switch inline checked>
  Checked switch input
</b-form-checkbox>

<b-form-checkbox id="flexSwitchCheckDisabled" switch inline disabled>
  Switch input
</b-form-checkbox>

<b-form-checkbox id="flexSwitchCheckCheckedDisabled1" switch inline checked disabled>
  Disabled checked switch input
</b-form-checkbox>

<div>
  <b-form-checkbox id="flexSwitchCheckRightDisabled" switch inline checked>
    Switch Right input
  </b-form-checkbox>
</div>

<div>
  <b-form-checkbox id="flexSwitchCheckCheckedDisabled2" switch inline disabled>
    Disabled checked switch input
  </b-form-checkbox>
</div>

<b-form-checkbox id="customSwitchsizesm" switch inline>
  Small Size Switch
</b-form-checkbox>

<b-form-checkbox id="customSwitchsizemd" switch inline class="form-switch-md">
  Medium Size Switch
</b-form-checkbox>

<b-form-checkbox id="customSwitchsizelg" switch inline class="form-switch-lg">
  Large Size Switch
</b-form-checkbox>`),c(`
          `)],-1),pe=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-"),c(" class with below-mentioned color variation to set a color switch.")],-1),_e=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),ge=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Switches Color -->
<b-form-group class="form-radio-primary mb-3">
  <b-form-checkbox class="" id="SwitchCheck1" switch checked>
    Switch Default
  </b-form-checkbox>
</b-form-group>

<b-form-group class="form-radio-secondary mb-3">
  <b-form-checkbox class="" id="SwitchCheck2" switch variant="secondary" checked>
    Switch Secondary
  </b-form-checkbox>
</b-form-group>

<b-form-group class="form-radio-success mb-3">
  <b-form-checkbox class="" id="SwitchCheck3" switch variant="success" checked>
    Switch Success
  </b-form-checkbox>
</b-form-group>

<b-form-group class="form-radio-warning mb-3">
  <b-form-checkbox class=" mb-md-0" id="SwitchCheck4" switch variant="warning" checked>
    Switch Warning
  </b-form-checkbox>
</b-form-group>    

<b-form-group class="form-radio-danger mb-3">
  <b-form-checkbox id="SwitchCheck5" switch variant="danger" checked>Switch Danger</b-form-checkbox>
</b-form-group>

<b-form-group class="form-radio-info mb-3">
  <b-form-checkbox id="SwitchCheck6" switch variant="info" checked>
    Switch Info
  </b-form-checkbox>
</b-form-group>

<b-form-group class="form-radio-dark mb-3">
  <b-form-checkbox id="SwitchCheck7" switch variant="dark" checked>
    Switch Dark
  </b-form-checkbox>
</b-form-group>`)],-1),we=l("p",{class:"text-muted"},[c("Use "),l("code",null,"form-check-inline"),c(" class to form-check class to set horizontally align checkboxes, radios, or switches.")],-1),ve={class:"mt-4 mt-lg-0"},Ce={class:"mt-4 mt-lg-0"},Re={class:"mt-4 mt-lg-0"},ye=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Ve=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Inline Checkbox -->
<b-form-checkbox id="inlineCheckbox6" value="option1" inline>
  1
</b-form-checkbox>

<b-form-checkbox id="inlineCheckbox7" value="option2" inline>
  2
</b-form-checkbox>

<b-form-checkbox id="inlineCheckbox8" value="option3" inline disabled>
  3 (disabled)
</b-form-checkbox>`),c(`

`),l("code",null,`<!-- Inline Radios -->
<b-form-radio id="inlineRadio1" name="inlineRadioOptions1" value="option1" inline>
  1
</b-form-radio>

<b-form-radio id="inlineRadio2" name="inlineRadioOptions2" value="option2" inline>
  2
</b-form-radio>

<b-form-radio id="inlineRadio3" name="inlineRadioOptions3" value="option3" inline disabled>
  3 (disabled)
</b-form-radio>`),c(`

`),l("code",null,`<!-- Inline Switches -->
<b-form-checkbox id="inlineswitch5" inline switch>
  1
</b-form-checkbox>

<b-form-checkbox id="inlineswitch6" inline switch>
  2
</b-form-checkbox>

<b-form-checkbox id="inlineswitchdisabled2" inline switch disabled>
  2 (disabled)
</b-form-checkbox>`)],-1),Se=l("p",{class:"text-muted"},[c("Omit the wrapping, "),l("code",null,"form-check"),c(" class for checkboxes, radios, or switches that have no label text. Remember to still provide some form of accessible name for assistive technologies (for instance, using aria-label).")],-1),De={class:"mt-4 mt-lg-0"},Ue={class:"mt-4 mt-lg-0"},Oe={class:"mt-4 mt-lg-0"},Pe=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),We=l("pre",{class:"language-markup",style:{height:"275px"}},[c(""),l("code",null,`<!-- Without labels Checkbox -->
<b-form-checkbox id="inlineCheckbox1" value="option1" inline>
</b-form-checkbox>

<b-form-checkbox id="inlineCheckbox2" value="option2" inline>
</b-form-checkbox>

<b-form-checkbox id="inlineCheckbox3" value="option3" inline disabled>
</b-form-checkbox>
`),c(`

`),l("code",null,`<!-- Without labels Radios -->
<b-form-radio-group name="inlineRadioOptions" inline>
  <b-form-radio id="WithoutinlineRadio1" value="option1">
    Option 1
  </b-form-radio>

  <b-form-radio id="WithoutinlineRadio2" value="option2">
    Option 2
  </b-form-radio>

  <b-form-radio id="WithoutinlineRadio3" value="option3" disabled>
    Option 3 (disabled)
  </b-form-radio>
</b-form-radio-group>
`),c(`

`),l("code",null,`<!-- Without labels Switches -->
<b-form-checkbox id="inlineswitch" inline switch>
</b-form-checkbox>

<b-form-checkbox id="inlineswitch1" inline switch>
</b-form-checkbox>

<b-form-checkbox id="inlineswitchdisabled" inline switch disabled>
</b-form-checkbox>`)],-1),ze=l("h4",{class:"card-title mb-0"},"Radio Toggle Buttons",-1),Le=l("p",{class:"text-muted"},[c("Create button-like checkboxes and radio buttons by using "),l("code",null,"btn"),c(" styles rather than form-check-label class on the <label> elements. These toggle buttons can further be grouped in a "),l("a",{href:"https://getbootstrap.com/docs/5.1/components/button-group/"},"button group"),c(" if needed. ")],-1),Ie={class:"hstack gap-2 flex-wrap"},He=l("label",{class:"btn btn-secondary",for:"option1"},"Checked",-1),Te=l("label",{class:"btn btn-secondary",for:"option2"},"Radio",-1),Me=l("label",{class:"btn btn-secondary",for:"option3"},"Disabled",-1),Be=l("label",{class:"btn btn-secondary",for:"option4"},"Radio",-1),Fe=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Ne=l("pre",{class:"language-markup",style:{height:"258px"}},[l("code",null,`<!-- Radio toggle buttons   -->
  <b-form-radio class="btn-check ms-n4" name="options" id="option1" checked> 
    <label class="btn btn-secondary" for="option1">Checked</label>
  </b-form-radio>

  <b-form-radio class="btn-check ms-n4" name="options" id="option2"> 
    <label class="btn btn-secondary" for="option2">Radio</label>
  </b-form-radio>

  <b-form-radio class="btn-check ms-n4" name="options" id="option3" disabled> 
    <label class="btn btn-secondary" for="option3">Disabled</label>
  </b-form-radio>

  <b-form-radio class="btn-check ms-n4" name="options" id="option4"> 
    <label class="btn btn-secondary" for="option4">Radio</label>
  </b-form-radio>`)],-1),qe=l("h4",{class:"card-title mb-0"},"Outlined Styles",-1),Ee=l("p",{class:"text-muted"},[c("Different variants of "),l("code",null,"btn"),c(" attribute, such as the various outlined styles, are supported.")],-1),je=l("div",{class:"hstack gap-2 flex-wrap"},[l("input",{type:"checkbox",class:"btn-check",id:"btn-check-outlined"}),l("label",{class:"btn btn-outline-primary",for:"btn-check-outlined"},"Single toggle"),l("input",{type:"checkbox",class:"btn-check",id:"btn-check-2-outlined",checked:""}),l("label",{class:"btn btn-outline-secondary",for:"btn-check-2-outlined"},"Checked"),l("input",{type:"radio",class:"btn-check",name:"options-outlined",id:"success-outlined",checked:""}),l("label",{class:"btn btn-outline-success",for:"success-outlined"},"Checked success radio"),l("input",{type:"radio",class:"btn-check",name:"options-outlined",id:"danger-outlined"}),l("label",{class:"btn btn-outline-danger",for:"danger-outlined"},"Danger radio")],-1),Ae=l("h5",{class:"fs-xs text-muted mb-0"},"HTML Preview",-1),Ge=l("pre",{class:"language-markup",style:{height:"275px"}},[l("code",null,`<!-- Outlined Styles -->
<div class="hstack gap-2 flex-wrap">
  <input type="checkbox" class="btn-check" id="btn-check-outlined">
  <label class="btn btn-outline-primary" for="btn-check-outlined">Single toggle</label> 

  <input type="checkbox" class="btn-check" id="btn-check-2-outlined" checked>
  <label class="btn btn-outline-secondary" for="btn-check-2-outlined">Checked</label> 

  <input type="radio" class="btn-check" name="options-outlined" id="success-outlined" checked>
  <label class="btn btn-outline-success" for="success-outlined">Checked success radio</label> 

  <input type="radio" class="btn-check" name="options-outlined" id="danger-outlined">
  <label class="btn btn-outline-danger" for="danger-outlined">Danger radio</label>
</div>`)],-1);function Je(Ke,i,Qe,Xe,d,Ye){const x=b("PageHeader"),k=b("b-card-title"),h=b("b-card-header"),n=b("b-form-checkbox"),a=b("b-form-group"),s=b("b-col"),m=b("b-row"),r=b("b-card-body"),f=b("b-card"),u=b("b-form-radio"),p=b("b-form-radio-group"),_=b("Layout");return R(),C(_,null,{default:o(()=>[e(x,{title:d.title,items:d.items},null,8,["title","items"]),e(m,null,{default:o(()=>[e(s,{lg:"12"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[e(k,{class:"mb-0"},{default:o(()=>[c("Checkbox")]),_:1})]),_:1}),e(r,null,{default:o(()=>[e(m,null,{default:o(()=>[e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",null,[V,S,e(a,null,{default:o(()=>[e(n,{modelValue:d.checkbox1,"onUpdate:modelValue":i[0]||(i[0]=t=>d.checkbox1=t),id:"formCheck1"},{default:o(()=>[c("Default checkbox")]),_:1},8,["modelValue"])]),_:1}),e(a,null,{default:o(()=>[e(n,{modelValue:d.checkbox2,"onUpdate:modelValue":i[1]||(i[1]=t=>d.checkbox2=t),id:"formCheck2"},{default:o(()=>[c("Checked checkbox")]),_:1},8,["modelValue"])]),_:1})])]),_:1}),e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",D,[U,O,l("div",null,[e(a,{class:"form-check-right"},{default:o(()=>[e(n,{modelValue:d.checkbox3,"onUpdate:modelValue":i[2]||(i[2]=t=>d.checkbox3=t),id:"flexCheckDisabled",disabled:""},{default:o(()=>[c("Disabled checkbox")]),_:1},8,["modelValue"])]),_:1})]),l("div",null,[e(a,{class:"form-check-right"},{default:o(()=>[e(n,{modelValue:d.checkbox4,"onUpdate:modelValue":i[3]||(i[3]=t=>d.checkbox4=t),id:"flexCheckCheckedDisabled",disabled:""},{default:o(()=>[c("Disabled checked checkbox")]),_:1},8,["modelValue"])]),_:1})])])]),_:1}),e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",P,[W,z,e(a,{class:"form-check-right"},{default:o(()=>[e(n,{modelValue:d.checkbox5,"onUpdate:modelValue":i[4]||(i[4]=t=>d.checkbox5=t),id:"formCheckboxRight1"},{default:o(()=>[c("Form Radio Right")]),_:1},8,["modelValue"])]),_:1}),l("div",null,[e(a,{class:"form-check-right"},{default:o(()=>[e(n,{modelValue:d.checkbox6,"onUpdate:modelValue":i[5]||(i[5]=t=>d.checkbox6=t),id:"flexCheckCheckedRightDisabled",disabled:""},{default:o(()=>[c("Disabled checked checkbox")]),_:1},8,["modelValue"])]),_:1})])])]),_:1}),e(s,{lg:"6"},{default:o(()=>[l("div",L,[I,l("div",null,[e(a,null,{default:o(()=>[e(n,{modelValue:d.checkbox7,"onUpdate:modelValue":i[6]||(i[6]=t=>d.checkbox7=t),id:"defaultIndeterminateCheck",indeterminate:""},{default:o(()=>[c("Indeterminate checkbox")]),_:1},8,["modelValue"])]),_:1})])])]),_:1})]),_:1})]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[H]),_:1}),e(r,null,{default:o(()=>[T]),_:1})]),_:1})]),_:1})]),_:1}),e(m,null,{default:o(()=>[e(s,{cols:"12"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[e(k,{class:"mb-0"},{default:o(()=>[c("Custom Checkboxes")]),_:1})]),_:1}),e(r,null,{default:o(()=>[e(m,null,{default:o(()=>[e(s,{md:"6"},{default:o(()=>[l("div",null,[M,l("div",null,[e(a,{class:"form-check-primary"},{default:o(()=>[e(n,{modelValue:d.checkbox2,"onUpdate:modelValue":i[7]||(i[7]=t=>d.checkbox2=t),id:"formCheck6"},{default:o(()=>[c("Checkbox Primary")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-secondary"},{default:o(()=>[e(n,{modelValue:d.checkbox21,"onUpdate:modelValue":i[8]||(i[8]=t=>d.checkbox21=t),id:"formCheck7"},{default:o(()=>[c("Checkbox Secondary")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-success"},{default:o(()=>[e(n,{modelValue:d.checkbox22,"onUpdate:modelValue":i[9]||(i[9]=t=>d.checkbox22=t),id:"formCheck8"},{default:o(()=>[c("Checkbox Success")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-warning"},{default:o(()=>[e(n,{modelValue:d.checkbox23,"onUpdate:modelValue":i[10]||(i[10]=t=>d.checkbox23=t),id:"formCheck9"},{default:o(()=>[c("Checkbox Warning")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-danger"},{default:o(()=>[e(n,{modelValue:d.checkbox24,"onUpdate:modelValue":i[11]||(i[11]=t=>d.checkbox24=t),id:"formCheck10"},{default:o(()=>[c("Checkbox Danger")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-info"},{default:o(()=>[e(n,{modelValue:d.checkbox25,"onUpdate:modelValue":i[12]||(i[12]=t=>d.checkbox25=t),id:"formCheck11"},{default:o(()=>[c("Checkbox Info")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-dark"},{default:o(()=>[e(n,{modelValue:d.checkbox26,"onUpdate:modelValue":i[13]||(i[13]=t=>d.checkbox26=t),id:"formCheck12"},{default:o(()=>[c("Checkbox Dark")]),_:1},8,["modelValue"])]),_:1})])])]),_:1}),e(s,{md:"6"},{default:o(()=>[l("div",B,[F,l("div",null,[e(a,{class:"form-check-outline form-check-primary"},{default:o(()=>[e(n,{modelValue:d.checkbox27,"onUpdate:modelValue":i[14]||(i[14]=t=>d.checkbox27=t),id:"formCheck13",class:"form-check-outline form-check-primary"},{default:o(()=>[c("Checkbox Outline Primary")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-outline form-check-secondary"},{default:o(()=>[e(n,{modelValue:d.checkbox28,"onUpdate:modelValue":i[15]||(i[15]=t=>d.checkbox28=t),id:"formCheck14",class:"form-check-outline form-check-secondary"},{default:o(()=>[c("Checkbox Outline Secondary")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-outline form-check-success"},{default:o(()=>[e(n,{modelValue:d.checkbox29,"onUpdate:modelValue":i[16]||(i[16]=t=>d.checkbox29=t),id:"formCheck15",class:"form-check-outline form-check-success"},{default:o(()=>[c("Checkbox Outline Success")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-outline form-check-warning"},{default:o(()=>[e(n,{modelValue:d.checkbox30,"onUpdate:modelValue":i[17]||(i[17]=t=>d.checkbox30=t),id:"formCheck16",class:"form-check-outline form-check-warning"},{default:o(()=>[c("Checkbox Outline Warning")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-outline form-check-danger"},{default:o(()=>[e(n,{modelValue:d.checkbox31,"onUpdate:modelValue":i[18]||(i[18]=t=>d.checkbox31=t),id:"formCheck17",class:"form-check-outline form-check-danger"},{default:o(()=>[c("Checkbox Outline Danger")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-outline form-check-info"},{default:o(()=>[e(n,{modelValue:d.checkbox32,"onUpdate:modelValue":i[19]||(i[19]=t=>d.checkbox32=t),id:"formCheck18",class:"form-check-outline form-check-info"},{default:o(()=>[c("Checkbox Outline Info")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-check-outline form-check-dark"},{default:o(()=>[e(n,{modelValue:d.checkbox33,"onUpdate:modelValue":i[20]||(i[20]=t=>d.checkbox33=t),id:"formCheck19",class:"form-check-outline form-check-dark"},{default:o(()=>[c("Checkbox Outline Dark")]),_:1},8,["modelValue"])]),_:1})])])]),_:1})]),_:1})]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[N]),_:1}),e(r,null,{default:o(()=>[q]),_:1})]),_:1})]),_:1})]),_:1}),e(m,null,{default:o(()=>[e(s,{lg:"12"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[e(k,{class:"mb-0"},{default:o(()=>[c("Radios")]),_:1})]),_:1}),e(r,null,{default:o(()=>[e(m,null,{default:o(()=>[e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",null,[E,j,e(a,null,{default:o(()=>[e(u,{modelValue:d.radio1,"onUpdate:modelValue":i[21]||(i[21]=t=>d.radio1=t),value:"ckecked",name:"flexRadioDefault",id:"flexRadioDefault1"},{default:o(()=>[c("Default radio")]),_:1},8,["modelValue"])]),_:1}),e(a,null,{default:o(()=>[e(u,{modelValue:d.radio1,"onUpdate:modelValue":i[22]||(i[22]=t=>d.radio1=t),value:"default",name:"flexRadioDefault",id:"flexRadioDefault2"},{default:o(()=>[c("Default checked radio")]),_:1},8,["modelValue"])]),_:1})])]),_:1}),e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",A,[G,J,e(a,null,{default:o(()=>[e(u,{modelValue:d.radio2,"onUpdate:modelValue":i[23]||(i[23]=t=>d.radio2=t),value:"checked-disabled",name:"flexRadioDisabled",id:"flexRadioDisabled",disabled:""},{default:o(()=>[c("Disabled radio")]),_:1},8,["modelValue"])]),_:1}),e(a,null,{default:o(()=>[e(u,{modelValue:d.radio2,"onUpdate:modelValue":i[24]||(i[24]=t=>d.radio2=t),value:"disabled",name:"flexRadioDisabled",id:"flexRadioCheckedDisabled",disabled:""},{default:o(()=>[c("Disabled checked radio")]),_:1},8,["modelValue"])]),_:1})])]),_:1}),e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",K,[Q,X,e(a,null,{default:o(()=>[e(u,{modelValue:d.radio3,"onUpdate:modelValue":i[25]||(i[25]=t=>d.radio3=t),value:"checked-disabled",name:"formradioRight",id:"formradioRight1",class:"form-check-right"},{default:o(()=>[c("Form Radio Right")]),_:1},8,["modelValue"])]),_:1}),e(a,null,{default:o(()=>[e(u,{modelValue:d.radio3,"onUpdate:modelValue":i[26]||(i[26]=t=>d.radio3=t),value:"right",name:"formradioRight",id:"flexCheckCheckedDisabled2",class:"form-check-right",disabled:""},{default:o(()=>[c("Disabled checked radio")]),_:1},8,["modelValue"])]),_:1})])]),_:1})]),_:1})]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[Y]),_:1}),e(r,null,{default:o(()=>[Z]),_:1})]),_:1})]),_:1})]),_:1}),e(m,null,{default:o(()=>[e(s,{cols:"12"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[e(k,{class:"mb-0"},{default:o(()=>[c("Custom Radio")]),_:1})]),_:1}),e(r,null,{default:o(()=>[e(m,null,{default:o(()=>[e(s,{md:"6"},{default:o(()=>[l("div",null,[$,e(a,{class:"form-radio-sucess"},{default:o(()=>[e(u,{modelValue:d.colorRadio,"onUpdate:modelValue":i[27]||(i[27]=t=>d.colorRadio=t),value:"null",name:"formradiocolor1",id:"formradioRight5",class:"form-radio-primary"},{default:o(()=>[c("Radio Primary")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-radio-sucess"},{default:o(()=>[e(u,{modelValue:d.colorRadio,"onUpdate:modelValue":i[28]||(i[28]=t=>d.colorRadio=t),value:"null",name:"formradiocolor2",id:"formradioRight6",class:"form-radio-secondary"},{default:o(()=>[c("Radio Secondary")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-radio-sucess"},{default:o(()=>[e(u,{modelValue:d.colorRadio,"onUpdate:modelValue":i[29]||(i[29]=t=>d.colorRadio=t),value:"null",name:"formradiocolor3",id:"formradioRight7",class:"form-radio-success"},{default:o(()=>[c("Radio Success")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-radio-sucess"},{default:o(()=>[e(u,{modelValue:d.colorRadio,"onUpdate:modelValue":i[30]||(i[30]=t=>d.colorRadio=t),value:"null",name:"formradiocolor4",id:"formradioRight8",class:"form-radio-warning"},{default:o(()=>[c("Radio Warning")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-radio-sucess"},{default:o(()=>[e(u,{modelValue:d.colorRadio,"onUpdate:modelValue":i[31]||(i[31]=t=>d.colorRadio=t),value:"null",name:"formradiocolor5",id:"formradioRight9",class:"form-radio-danger"},{default:o(()=>[c("Radio Danger")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-radio-sucess"},{default:o(()=>[e(u,{modelValue:d.colorRadio,"onUpdate:modelValue":i[32]||(i[32]=t=>d.colorRadio=t),value:"null",name:"formradiocolor6",id:"formradioRight10",class:"form-radio-info"},{default:o(()=>[c("Radio Info")]),_:1},8,["modelValue"])]),_:1}),e(a,{class:"form-radio-sucess"},{default:o(()=>[e(u,{modelValue:d.colorRadio,"onUpdate:modelValue":i[33]||(i[33]=t=>d.colorRadio=t),value:"null",name:"formradiocolor7",id:"formradioRight11",class:"form-radio-dark"},{default:o(()=>[c("Radio Dark")]),_:1},8,["modelValue"])]),_:1})])]),_:1})]),_:1})]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[ee]),_:1}),e(r,null,{default:o(()=>[oe]),_:1})]),_:1})]),_:1})]),_:1}),e(m,null,{default:o(()=>[e(s,{cols:"12"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[e(k,{class:"mb-0"},{default:o(()=>[c("Switches")]),_:1})]),_:1}),e(r,null,{default:o(()=>[e(m,null,{default:o(()=>[e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",null,[le,ce,l("div",null,[e(n,{id:"flexSwitchCheckDefault",switch:"",inline:""},{default:o(()=>[c(" Default switch input ")]),_:1})]),l("div",null,[e(n,{id:"flexSwitchCheckChecked",switch:"",inline:"",checked:""},{default:o(()=>[c(" Checked switch input ")]),_:1})])])]),_:1}),e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",de,[ie,te,l("div",null,[e(n,{id:"flexSwitchCheckDisabled",switch:"",inline:"",disabled:""},{default:o(()=>[c(" Switch input ")]),_:1})]),l("div",null,[e(n,{id:"flexSwitchCheckCheckedDisabled1",switch:"",inline:"",checked:"",disabled:""},{default:o(()=>[c(" Disabled checked switch input ")]),_:1})])])]),_:1}),e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",ne,[ae,se,l("div",null,[e(a,{class:"form-check-right"},{default:o(()=>[e(n,{id:"flexSwitchCheckRightDisabled",switch:"",inline:"",checked:""},{default:o(()=>[c(" Switch Right input ")]),_:1})]),_:1})]),l("div",null,[e(a,{class:"form-check-right"},{default:o(()=>[e(n,{id:"flexSwitchCheckCheckedDisabled2",switch:"",inline:"",disabled:""},{default:o(()=>[c(" Disabled checked switch input ")]),_:1})]),_:1})])])]),_:1}),e(s,{lg:"4",md:"6"},{default:o(()=>[l("div",re,[ue,me,l("div",be,[e(n,{id:"customSwitchsizesm",switch:"",checked:""},{default:o(()=>[c(" Small Size Switch ")]),_:1})]),l("div",he,[e(n,{id:"customSwitchsizemd",switch:"",class:"form-switch-md me-2"},{default:o(()=>[c(" Medium Size Switch ")]),_:1})]),l("div",fe,[e(n,{id:"customSwitchsizelg",switch:"",checked:"",class:"form-switch-lg me-2"},{default:o(()=>[c(" Large Size Switch ")]),_:1})])])]),_:1})]),_:1})]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[ke]),_:1}),e(r,null,{default:o(()=>[xe]),_:1})]),_:1})]),_:1})]),_:1}),e(m,null,{default:o(()=>[e(s,{cols:"12"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[e(k,{class:"mb-0"},{default:o(()=>[c("Switches Color")]),_:1})]),_:1}),e(r,null,{default:o(()=>[pe,e(m,null,{default:o(()=>[e(s,{md:"6"},{default:o(()=>[e(a,{class:"form-radio-primary mb-3"},{default:o(()=>[e(n,{class:"",id:"SwitchCheck1",switch:"",checked:""},{default:o(()=>[c(" Switch Default ")]),_:1})]),_:1}),e(a,{class:"form-radio-secondary mb-3"},{default:o(()=>[e(n,{class:"",id:"SwitchCheck2",switch:"",variant:"secondary",checked:""},{default:o(()=>[c(" Switch Secondary ")]),_:1})]),_:1}),e(a,{class:"form-radio-success mb-3"},{default:o(()=>[e(n,{class:"",id:"SwitchCheck3",switch:"",variant:"success",checked:""},{default:o(()=>[c(" Switch Success ")]),_:1})]),_:1}),e(a,{class:"form-radio-warning mb-3"},{default:o(()=>[e(n,{class:"mb-md-0",id:"SwitchCheck4",switch:"",variant:"warning",checked:""},{default:o(()=>[c(" Switch Warning ")]),_:1})]),_:1})]),_:1}),e(s,{md:"6"},{default:o(()=>[l("div",null,[e(a,{class:"form-radio-danger mb-3"},{default:o(()=>[e(n,{id:"SwitchCheck5",switch:"",variant:"danger",checked:""},{default:o(()=>[c("Switch Danger")]),_:1})]),_:1}),e(a,{class:"form-radio-info mb-3"},{default:o(()=>[e(n,{id:"SwitchCheck6",switch:"",variant:"info",checked:""},{default:o(()=>[c(" Switch Info ")]),_:1})]),_:1}),e(a,{class:"form-radio-dark mb-3"},{default:o(()=>[e(n,{id:"SwitchCheck7",switch:"",variant:"dark",checked:""},{default:o(()=>[c(" Switch Dark ")]),_:1})]),_:1})])]),_:1})]),_:1})]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[_e]),_:1}),e(r,null,{default:o(()=>[ge]),_:1})]),_:1})]),_:1})]),_:1}),e(m,null,{default:o(()=>[e(s,{cols:"12"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[e(k,{class:"mb-0"},{default:o(()=>[c("Inline Checkbox & Radios")]),_:1})]),_:1}),e(r,null,{default:o(()=>[we,e(m,null,{default:o(()=>[e(s,{lg:"4"},{default:o(()=>[l("div",ve,[e(n,{id:"inlineCheckbox6",value:"option1",inline:""},{default:o(()=>[c(" 1 ")]),_:1}),e(n,{id:"inlineCheckbox7",value:"option2",inline:""},{default:o(()=>[c(" 2 ")]),_:1}),e(n,{id:"inlineCheckbox8",value:"option3",inline:"",disabled:""},{default:o(()=>[c(" 3 (disabled) ")]),_:1})])]),_:1}),e(s,{lg:"4"},{default:o(()=>[l("div",Ce,[e(u,{id:"inlineRadio1",name:"inlineRadioOptions1",value:"option1",inline:""},{default:o(()=>[c(" 1 ")]),_:1}),e(u,{id:"inlineRadio2",name:"inlineRadioOptions2",value:"option2",inline:""},{default:o(()=>[c(" 2 ")]),_:1}),e(u,{id:"inlineRadio3",name:"inlineRadioOptions3",value:"option3",inline:"",disabled:""},{default:o(()=>[c(" 3 (disabled) ")]),_:1})])]),_:1}),e(s,{lg:"4"},{default:o(()=>[l("div",Re,[e(n,{id:"inlineswitch5",inline:"",switch:""},{default:o(()=>[c(" 1 ")]),_:1}),e(n,{id:"inlineswitch6",inline:"",switch:""},{default:o(()=>[c(" 2 ")]),_:1}),e(n,{id:"inlineswitchdisabled2",inline:"",switch:"",disabled:""},{default:o(()=>[c(" 2 (disabled) ")]),_:1})])]),_:1})]),_:1})]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[ye]),_:1}),e(r,null,{default:o(()=>[Ve]),_:1})]),_:1})]),_:1})]),_:1}),e(m,null,{default:o(()=>[e(s,{cols:"12"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[e(k,{class:"mb-0"},{default:o(()=>[c("Without Labels")]),_:1})]),_:1}),e(r,null,{default:o(()=>[Se,e(m,null,{default:o(()=>[e(s,{lg:"4"},{default:o(()=>[l("div",De,[e(n,{id:"inlineCheckbox1",value:"option1",inline:""}),e(n,{id:"inlineCheckbox2",value:"option2",inline:""}),e(n,{id:"inlineCheckbox3",value:"option3",inline:"",disabled:""})])]),_:1}),e(s,{lg:"4"},{default:o(()=>[l("div",Ue,[e(p,{name:"inlineRadioOptions",inline:""},{default:o(()=>[e(u,{id:"WithoutinlineRadio1",value:"option1"},{default:o(()=>[c(" Option 1 ")]),_:1}),e(u,{id:"WithoutinlineRadio2",value:"option2"},{default:o(()=>[c(" Option 2 ")]),_:1}),e(u,{id:"WithoutinlineRadio3",value:"option3",disabled:""},{default:o(()=>[c(" Option 3 (disabled) ")]),_:1})]),_:1})])]),_:1}),e(s,{lg:"4"},{default:o(()=>[l("div",Oe,[e(n,{id:"inlineswitch",inline:"",switch:""}),e(n,{id:"inlineswitch1",inline:"",switch:""}),e(n,{id:"inlineswitchdisabled",inline:"",switch:"",disabled:""})])]),_:1})]),_:1})]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[Pe]),_:1}),e(r,null,{default:o(()=>[We]),_:1})]),_:1})]),_:1})]),_:1}),e(m,null,{default:o(()=>[e(s,{lg:"6"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[ze]),_:1}),e(r,null,{default:o(()=>[Le,l("div",Ie,[e(u,{class:"btn-check ms-n4",name:"options",id:"option1",checked:""},{default:o(()=>[He]),_:1}),e(u,{class:"btn-check ms-n4",name:"options",id:"option2"},{default:o(()=>[Te]),_:1}),e(u,{class:"btn-check ms-n4",name:"options",id:"option3",disabled:""},{default:o(()=>[Me]),_:1}),e(u,{class:"btn-check ms-n4",name:"options",id:"option4"},{default:o(()=>[Be]),_:1})])]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[Fe]),_:1}),e(r,null,{default:o(()=>[Ne]),_:1})]),_:1})]),_:1}),e(s,{lg:"6"},{default:o(()=>[e(f,{"no-body":""},{default:o(()=>[e(h,null,{default:o(()=>[qe]),_:1}),e(r,null,{default:o(()=>[Ee,je]),_:1}),e(r,{class:"bg-light border-bottom border-top bg-opacity-25"},{default:o(()=>[Ae]),_:1}),e(r,null,{default:o(()=>[Ge]),_:1})]),_:1})]),_:1})]),_:1})]),_:1})}const io=v(y,[["render",Je]]);export{io as default};
