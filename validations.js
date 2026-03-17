function validarFormulario(){
let nombre = document.querySelector("[name='nombre']").value
let precio = document.querySelector("[name='precio']").value
let regexNombre = /^[a-zA-Z\s]{3,40}$/
if(!regexNombre.test(nombre)){
alert("Nombre inválido")
return false
}
if(precio <= 0){
alert("Precio inválido")
return false
}
return true
}
