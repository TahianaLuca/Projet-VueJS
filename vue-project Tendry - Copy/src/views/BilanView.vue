<template>
   <!--
   <div class="content">
     <div style="border: 0.2px solid slategray;width: 150%;height: 1%;margin-right: 5%;">
        <img src="C:\Users\Administrator\Desktop\vue-project Tendry - Copy\vraiBilanm.png" width="100%" height="0%" alt="" style="background-size:cover;">
        <span style="color: black;">BILAN</span>
     </div>
     <div style="border: 0.2px solid slategray;width: 120%;height: 1%;">
        
     </div>
    </div>
   
   
   
   --> 
    
    <div style="display: flex;">
        <div class="content" >
        <div class="card bg-dark text-white">
            <img src="./../../VraiBilanm.png" class="card-img" alt="Image" >
             <div class="card-img-overlay">
                 <h1 class="card-title">BILAN</h1>
                 <p class="card-text" id="prix">Prix et Somme</p>
                 <p class="card-text" id="prod">Des Produits</p>
             </div>
        </div>
    </div>
    <div id="vale" class="card bg-dark text-white">
        <br><br>
        <h2> <span class="cont">Prix Minimal:</span> <span class="val">{{ min }} Ar </span></h2>
        <h2><span  class="cont">Prix Maximal:</span> <span class="val">{{ max }} Ar</span> </h2>
        <h2><span class="cont">Total:</span> <span class="val">{{ total }} Ar</span></h2>
        
    </div>
  

    </div>
    

   
    

</template>

<style>
.val{
color: white;
}
.cont
{
    color: darkcyan;
}
#vale
{
    text-align: center;
}
@media screen and (max-width:700px) 
{
    .card-img-overlay
{
    text-align: center;
    margin-top: 3%;
}
.card-title
{
    font-size: 300%;
    color: white;
    font-weight: 30%;
}
#prix
{
    color: aqua;
    font-size: 200%;
}
#prod
{
    color: coral;
    font-size: 200%;
    font-weight: 30%;
}
#vale
{
    width: 70%;
    color: red;
}
}
@media screen and (min-width:701px )   and (max-width:1000px)
{
    .card-img-overlay
{
    text-align: center;
    margin-top: 10%;
}
.card-title
{
    font-size: 350%;
    color: white;
    font-weight: 30%;
}
#prix
{
    color: aqua;
    font-size: 250%;
}
#prod
{
    color: coral;
    font-size: 250%;
    font-weight: 30%;
}
#vale
{
    width: 70%;
    background-color: aqua;
}

}
@media screen and (max-width : 1300px  )   and (min-width:1001px)
{
    .card-img-overlay
{
    text-align: center;
    margin-top: 6%;
}
.card-title
{
    font-size: 400%;
    color: white;
    font-weight: 30%;
}
#prix
{
    color: aqua;
    font-size: 300%;
}
#prod
{
    color: coral;
    font-size: 300%;
    font-weight: 100%;
}
#vale
{
    width: 70%;
    background-color: aqua;
    padding-top: 10%;
}


}
@media screen and (max-width :1600px  )   and (min-width:1301px)
{
    .card-img-overlay
{
    text-align: center;
    margin-top: 8%;
}
.card-title
{
    font-size: 400%;
    color: white;
    font-weight: 30%;
}
#prix
{
    color: aqua;
    font-size: 350%;
}
#prod
{
    color: coral;
    font-size: 350%;
    font-weight: 100%;
}
#vale
{
    width: 70%;
    background-color: aqua;
    padding-top: 10%;
}


}
@media screen and (max-width : 2100px  )   and (min-width:1601px)
{
    .card-img-overlay
{
    text-align: center;
    margin-top: 10%;
}
.card-title
{
    font-size: 450%;
    color: white;
    font-weight: 30%;
}
#prix
{
    color: aqua;
    font-size: 400%;
}
#prod
{
    color: coral;
    font-size: 400%;
    font-weight: 100%;
}
#vale
{
    width: 70%;
    background-color: aqua;
    padding-top: 10%;
}

}




</style>




<script setup>

 import { onMounted,ref } from 'vue';
 import axios from 'axios';
import { Bar } from 'vue-chartjs';
 const tableA = ref([]);
 const min = ref(0)
 const max = ref(0)
 const total = ref(0)
 

 const dat = async () =>
 {
    const response = await axios.post("http://localhost/BackendVueJs/Backend.php?action=bilan");
    tableA.value = response.data;
    total.value =  tableA.value.reduce((total,produits) =>
    {
        return total+produits.prix * produits.quantite ;

    } ,0);
     min.value = Math.min(...tableA.value.map(p => parseFloat(p.prix)));
     max.value = Math.max(...tableA.value.map(p => parseFloat(p.prix)));
     
 }
 onMounted(async () =>
 {
    dat()
    
 });
</script>