document.querySelectorAll(".cardForm").forEach(form => {
  form.addEventListener("submit", e => {
    e.preventDefault();   
    const inputs = Array.from(form.querySelectorAll("input"));
    const allFilled = inputs.every(input => input.value.trim() !== "");
    const valid = inputs.every(input => input.checkValidity());

    if(!allFilled){
      alert("يرجى تعبئة جميع الحقول!");
      return;
    }

    if(!valid){
      alert("يرجى التأكد من صحة البيانات المدخلة حسب كل حقل!");
      return;
    }

    const name = inputs[0].value;
    const card = inputs[1].value;
    const exp = inputs[2].value;
    const cvv = inputs[3].value;

    prompt("The data has been entered successfully", `اسم: ${name}\nرقم البطاقة: ${card}\nتاريخ الانتهاء: ${exp}\nCVV: ${cvv}`);
  });
});
//22222222
const section = document.querySelector("#counter-section");
const counters = document.querySelectorAll(".counter");
let started = false;
function startCounter(){
if(started) return;
counters.forEach(counter => {
let target = +counter.getAttribute("data-target");
let count = 0;
let speed = target / 80;
function updateCounter(){
count += speed;
if(count < target){
counter.innerText = Math.floor(count);
requestAnimationFrame(updateCounter);
}else{
counter.innerText = target;
}
}
updateCounter();
});
started = true;
}
const observer = new IntersectionObserver(entries => {
entries.forEach(entry => {
if(entry.isIntersecting){
startCounter();
}
});
});
observer.observe(section);
