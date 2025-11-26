/*
let a = 5
let b = 6;
let suma = a + b
console.log("la suma es: " +suma)
if(a>b){
console.log("a es mayor que b")
}else{
console.log("b es mayor que a")
}
for(let i=0; i<10; i++){
console.log("El valor de i es: " + i)
}
function message(){
console.log("que mas")
}
message()
function messageHola(name){
return "Hola " + name
}
console.log(messageHola("Carlos"))

let suma_with_params = (a,b) => a+b
console.log(suma_with_params(10,20))*/

let count = 0;
function countClick(count){
    return count++;
}


function changeText(){
    count = countClick(count);
   if(count % 2 == 0){
    document.getElementById("title").innerHTML = "Texto cambiado";
   }else{
    document.getElementById("title").innerHTML = "Aqui va el articulo";
   }
}

function sum(){
    var num1 =document.getElementById("num1").value;
    var num2 =document.getElementById("num2").value;
    var result = parseInt(num1) + parseInt(num2);
    document.getElementById("result").innerHTML = result;
}