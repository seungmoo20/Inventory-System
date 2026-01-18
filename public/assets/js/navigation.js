document.addEventListener("DOMContentLoaded",()=>{
const g=document.getElementById("greeting")
const t=document.getElementById("time")
const n=new Date(),h=n.getHours()
g.textContent=h<11?"Selamat Pagi":h<15?"Selamat Siang":h<18?"Selamat Sore":"Selamat Malam"
t.textContent=n.toLocaleDateString("id-ID",{weekday:"long",day:"numeric",month:"long",year:"numeric",hour:"2-digit",minute:"2-digit"})
})
