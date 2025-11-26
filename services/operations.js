class suma{

    constructor(number1,number2){
        this.number1 = number1;
        this.number2 = number2;      
}
    sumOfNumbers(){
        return this.number1 + this.number2;
    }

    
}

function sumar(){
    let num1 = parseFloat(document.getElementById("num1").value);
    let num2 = parseFloat(document.getElementById("num2").value);
    var objeto = new suma(num1,num2);
    let result = objeto.sumOfNumbers();
    document.getElementById("result").innerHTML = "La suma es: " + result;
}