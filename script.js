const form=document.getElementById("biodataForm");

const rules={
fullname:/^[A-Za-z ]{3,}$/,
birthdate:/^\d{2}\/\d{2}\/\d{4}$/,
birthplace:/^.{2,}$/,
country:/^[A-Za-z ]+$/,
height:/^[0-9 ftin.]+$/,
occupation:/^[A-Za-z ]{2,}$/,
father:/^[A-Za-z ]+$/,
mother:/^[A-Za-z ]+$/,
phone:/^[0-9]{10,}$/
};

function showError(input,msg){
removeError(input);
const e=document.createElement("small");
e.className="error";
e.textContent=msg;
input.parentElement.appendChild(e);
input.style.border="2px solid red";
}

function removeError(input){
const e=input.parentElement.querySelector(".error");
if(e)e.remove();
input.style.border="1px solid #10204c";
}

function validateInput(input){
const val=input.value.trim();
if(val===""){showError(input,"Required");return false;}
if(rules[input.name]&&!rules[input.name].test(val)){
showError(input,"Invalid format");return false;}
removeError(input);return true;
}

form.querySelectorAll("input,select,textarea").forEach(i=>{
i.addEventListener("blur",()=>validateInput(i));
});

form.addEventListener("submit",e=>{
let ok=true;
form.querySelectorAll("input,select,textarea").forEach(i=>{
if(!validateInput(i)) ok=false;
});
if(!ok){
    e.preventDefault();
} else {
    // allow normal form submit to PHP endpoints
}
});

photo.onchange=function(){
const f=this.files[0];
if(!f.type.startsWith("image/")||f.size>5*1024*1024){
alert("Invalid image");this.value="";return;}
const r=new FileReader();
r.onload=e=>{preview.src=e.target.result;preview.style.display="block";}
r.readAsDataURL(f);
};