// LOADING
window.addEventListener("load", () => {
    document.getElementById("loading").style.display = "none";
});

// DARK MODE
function darkMode(){
    document.body.classList.toggle("dark");
}

// VALIDASI FORM
const form = document.getElementById("bmiForm");

form.addEventListener("submit", function(e){

    const berat = document.getElementById("berat").value;
    const tinggi = document.getElementById("tinggi").value;

    if(berat <= 0 || tinggi <= 0){
        alert("Input tidak valid!");
        e.preventDefault();
    }

});

// TOAST
function showToast(){

    const toast = document.getElementById("toast");

    toast.classList.add("show");

    setTimeout(()=>{
        toast.classList.remove("show");
    },3000);

}

if(bmiValue > 0){
    showToast();
}

// CHART
const ctx = document.getElementById('bmiChart');

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['BMI'],
        datasets: [{
            label: 'BMI',
            data: [bmiValue, 40],
        }]
    }
});

// HISTORY BMI
let historyBMI = JSON.parse(localStorage.getItem("historyBMI")) || [];

if(bmiValue > 0){
    historyBMI.push(bmiValue);
}

localStorage.setItem(
    "historyBMI",
    JSON.stringify(historyBMI)
);

const historyList = document.getElementById("historyList");

historyBMI.forEach((item,index)=>{

    let li = document.createElement("li");

    li.innerHTML = `
        Perhitungan ${index + 1} :
        BMI = ${item}
    `;

    historyList.appendChild(li);

});
