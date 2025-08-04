<template>
<div class="blurOpacity"></div>
<div class="ajoutForm">
  <div>
    <form @submit.prevent="submitForm2">
      <div class="modalTitle">
        <h2>Modifier Produit </h2>
        <RouterLink to="/"> <button type="button" class="btn-close" @click="fermerUpdate" ></button></RouterLink>
        
      </div>
      <div class="mt-2">
        <div class="form-floating mb-3">
          <input  placeholder="Numero du Location" required class="form-control" v-model="numeroprod"  />
          <label class="text text-dark" >Numero de Produit</label>
        </div> 
        <div class="form-floating mb-3">
          <input  placeholder="nomEleve" required class="form-control" v-model="design"/>
          <label class="text text-dark">Designation</label>
        </div>
        <div class="form-floating mb-3">
          <input   placeholder="matricule" required class="form-control" type="number" v-model="quantite" />
          <label class="text text-dark">Quantite</label>
        </div>
        <div class="form-floating mb-3">
          <input  placeholder="nomEleve" required class="form-control" type="number" v-model="prix" />
          <label class="text text-dark">Prix</label>
        </div>
      </div>
      <div class="hstack gap-2 justify-content-end">
        <span class="btn btn-light" @click="fermerUpdate" >Annuler</span>
        <button type="submit" class="btn btn-success" >Modifier</button>
      </div>
    </form>
  </div>
</div>
</template>
<!-- <script>
export default 
{
  props : ['num','design','quantite','prix'],
  
}

</script> -->

<script setup>
import { ref, defineEmits, computed } from 'vue';
import axios, { Axios } from 'axios'
import { useRouter } from 'vue-router';
// const router = useRouter();
// const numeroprod = ref('');
// const design = ref('');
// const quantite = ref(0);
// const prix = ref(0);
const annuler = async () =>
{
  router.push("/");
}

const fermerUpdate = () => {
  emit('emitfonc')
}

const emit = defineEmits('emitfonc')

const props = defineProps({
  prod : String
})
 

const submitForm2 = async () =>
{
       const ajouter = axios.put("http://localhost/BackendVueJs/Backend.php?action=modifier&numprod2="+numeroprod+"&design2="+design+"&quantite2="+parseInt(quantite)+"&prix2="+parseFloat(prix))
       router.push("/");
}


    
  
  

</script>

  
<style></style>













