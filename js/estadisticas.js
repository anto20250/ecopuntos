const materiales = {

labels:[
"Papel",
"Botellas",
"Tapas"
],

datasets:[{

label:"Kilogramos",

data:[50,80,20]

}]

};



new Chart(

document.getElementById("materialesChart"),

{

type:"bar",

data:materiales

}

);





const secciones = {


labels:[

"Sección 1",
"Sección 2",
"Sección 3"

],


datasets:[{

label:"Puntos",

data:[300,200,500]

}]

};



new Chart(

document.getElementById("seccionesChart"),

{

type:"pie",

data:secciones

}

);

