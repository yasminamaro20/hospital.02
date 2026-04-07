<?php ?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    font-family:Segoe UI;
    background:#f5f7fb;
    text-align:center;
}

/* CONTAINER */
.container{
    max-width:400px;
    margin:auto;
    padding:20px;
}

/* TIMER BOX */
.timer-box{
    background:#fff;
    padding:10px;
    border-radius:10px;
    margin:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    font-size:20px;
}

/* BOTÕES */
.btn{
    width:100%;
    padding:12px;
    margin:5px 0;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

.start{ background:#5b6cff; color:white;}
.cpr{ background:#ff7b5b; color:white;}
.meds{ background:#6c5ce7; color:white;}
.event{ background:#636e72; color:white;}
.shock{ background:#f1c40f; color:black;}

h1{margin-bottom:20px;}

ul{
    text-align:left;
    padding:0;
}

li{
    background:#fff;
    margin:5px 0;
    padding:10px;
    border-radius:6px;
}
</style>
</head>

<body>

<div class="container">

<h1>Code Scribe</h1>

<div class="timer-box" id="timer">00:00:00</div>
<button class="btn start" onclick="start()">Start Code</button>

<div class="timer-box" id="cpr">00:00:00</div>
<button class="btn cpr" onclick="cpr()">Start CPR</button>

<div class="timer-box" id="med">00:00:00</div>
<button class="btn event" onclick="registrar('MED','Epinefrina')">Epinephrine</button>

<button class="btn meds" onclick="registrar('EVENTO','Evento geral')">Events</button>
<button class="btn shock" onclick="registrar('CHOQUE','Choque aplicado')">Shock</button>

<h3>Time | Evento</h3>
<ul id="lista"></ul>

</div>

<script>
let tempo=0;
let tempoCpr=0;

// TIMER PRINCIPAL
function start(){
 setInterval(()=>{
  tempo++;
  atualizar("timer", tempo);
 },1000);

 registrar('INICIO','Início da parada');
}

// CPR
function cpr(){
 tempoCpr=0;
 setInterval(()=>{
  tempoCpr++;
  atualizar("cpr", tempoCpr);
 },1000);

 registrar('RCP','Início RCP');
}

// FORMATAR TEMPO
function atualizar(id, t){
 let h=Math.floor(t/3600);
 let m=Math.floor((t%3600)/60);
 let s=t%60;

 document.getElementById(id).innerText =
 (h<10?"0":"")+h+":"+
 (m<10?"0":"")+m+":"+
 (s<10?"0":"")+s;
}

// REGISTRAR EVENTO
function registrar(tipo, desc){
 let tempoAtual = document.getElementById("timer").innerText;

 fetch("salvar.php",{
  method:"POST",
  headers:{"Content-Type":"application/x-www-form-urlencoded"},
  body:`tipo=${tipo}&desc=${desc}&tempo=${tempoAtual}`
 });

}

// ATUALIZA LISTA
function atualizarLista(){
 fetch("listar.php")
 .then(r=>r.text())
 .then(d=>{
  document.getElementById("lista").innerHTML=d;
 });
}

setInterval(atualizarLista,2000);
</script>

</body>
</html>