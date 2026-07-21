const searchBox=document.getElementById("liveSearch");

const results=document.getElementById("searchResults");

searchBox.addEventListener("keyup",function(){

let text=this.value;

if(text.length<2){

results.innerHTML="";
results.style.display="none";

return;

}

fetch("ajax/search.php?search="+encodeURIComponent(text))

.then(res=>res.text())

.then(data=>{

results.innerHTML=data;

results.style.display="block";

});

});

document.addEventListener("click",function(e){

if(!document.querySelector(".search-area").contains(e.target)){

results.style.display="none";

}

});