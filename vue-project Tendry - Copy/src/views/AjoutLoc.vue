<template>
<div class="blurOpacity"></div>
<div class="ajoutForm">
  <div>
    <form @submit.prevent="submitForm">
      <div class="modalTitle">
        <h2>Nouveau Produit</h2>
        <button type="button" class="btn-close" @click="annuler"></button>
      </div>
      <div class="mt-2">
        <div class="form-floating mb-3">
          <input  placeholder="Numero du Location" required class="form-control" v-model="numeroprod" v-if="numeroprod.length==4" style="border: solid green 2px;"/>
          <input  placeholder="la longueur de la chaine doit etre 4" required class="form-control"  v-model="numeroprod" v-else style="border: solid red 2px;" />
          <label class="text text-dark" >Numero de Produit</label>
        </div> 
        <div class="form-floating mb-3">
          <input  placeholder="nomEleve" required class="form-control" v-model="design" />
          <label class="text text-dark">Designation</label>
        </div>
        <div class="form-floating mb-3">
          <input   placeholder="matricule" required class="form-control" type="number" v-model="quantite"/>
          <label class="text text-dark">Quantite</label>
        </div>
        <div class="form-floating mb-3">
          <input v-model="prix" placeholder="nomEleve" required class="form-control" type="number" />
          <label class="text text-dark">Prix</label>
        
        </div>
      </div>
      <div class="hstack gap-2 justify-content-end">
        <span class="btn btn-light" @click="annuler">Annuler</span>
        <button type="submit" class="btn btn-success" >Ajouter</button>
        
      </div>
    </form>
  </div>
</div>
<div class="card shadow" style="max-width: 1200px;margin-left: 30%;border-radius: 5%;left: 10%;position:absolute;bottom: 30%;" v-if="etat==true">
        <div>
                <img src="./../../OkIconne.png" alt="" height="35%" width="27%" style="margin-left: 35%;position: absolute;bottom: 80%;">
        </div>
        <div class="card-header text-bg-danger text-center fw-bold py-3 fs-5" style="border-top-left-radius: 0.8rem; border-top-right-radius: 0.8rem;">
    
        </div>
        <div class="bg-light p-3 mb-4" style="height: 80px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:black; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            SUCCES 
        </div>
        <div class="bg-light p-3 mb-4" style="height: 20px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:mediumseagreen; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            Enregistrement
        </div>
        
    <button type="button" class="btn btn-danger w-6 mb-20 py-6 fw-bold" style="background-color: seagreen;" @click="annuler">OK</button>
</div>
<div class="card shadow" style="max-width: 1200px;margin-left: 30%;border-radius: 5%;left: 10%;position:absolute;bottom: 30%;" v-if="SupEtat==false">
        <div>
                <img src="C:\Users\Administrator\Desktop\vue-project Tendry - Copy\ErrorMessage.png" alt="" height="30%" width="22%" style="margin-left: 40%;position: absolute;bottom: 80%;">
        </div>
        <div class="card-header text-bg-danger text-center fw-bold py-3 fs-5" style="border-top-left-radius: 0.8rem; border-top-right-radius: 0.8rem;">
    Delete profile?
        </div>
        <div class="bg-light p-3 mb-4" style="height: 80px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:red; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            ECHEC
        </div>
        <div class="bg-light p-3 mb-4" style="height: 20px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:black; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            Enregistrement    
        </div>
    <button type="button" class="btn btn-danger w-6 mb-20 py-6 fw-bold" @click="SupEtat=true" >OK</button>
    

</div>


</template>

<script setup>
import { ref, defineEmits, computed } from 'vue';
import axios from 'axios'
import { useRouter } from 'vue-router';
import { onMounted } from 'vue';
const router = useRouter();
const numeroprod = ref('');
const design = ref('');
const quantite = ref('');
const prix = ref('');
const produits = ref('');
const etat = ref(false)
const SupEtat = ref(true)
const submitForm = async () =>
{
       const ajouter = await axios.post("http://localhost/BackendVueJs/Backend.php?action=ajouter&numprod="+numeroprod.value+"&design="+design.value+"&quantite="+parseInt(quantite.value)+"&prix="+parseInt(prix.value));
                      numeroprod.value="";
                      design.value="";
                      quantite.value="";
                      prix.value="";
                      etat.value = ajouter.data.succes;
                      SupEtat.value = ajouter.data.succes;
                      
}




const annuler = () =>
{
  router.push('/')
}



</script>

  
<style></style>













