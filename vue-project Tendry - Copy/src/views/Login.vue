<template>
  <div class="container feno" v-if="connex==true">
    <div class="row">
    <div class=" col-lg-6 form">
      <form @submit.prevent="Validation" >
            <div class="modalTitle">
              <h2 class="text-center alert">Login </h2>
              <div class="form-floating mb-3">
                <input  placeholder="Gmail" required class="form-control" type="email" v-model="nameb" />
                <label class="text text-dark" >Gmail </label>
              </div> 
              <div class="form-floating mb-3">
                <input  placeholder="Password" required class="form-control" type="password" v-model="password"  />
                <label class="text text-dark" >Password</label>
              </div> 
              <button type="submit" class="btn btn-success con" @click="Validation"> Connexion </button><br><br>
              <span id="lien" class="alert">
              Avez-Vous un Compte? <a class="alert ins " @click="changerEtat"> Inscription</a>
            </span>
            </div>
      </form>
    </div>
    <div class="col-lg-5 back" >
    <img src="./../freelance-img.jpg" alt="" id="image">
    </div>
         

  </div>
  <div class="container feno" v-if="vrai==true">
    <div class="card shadow" style="max-width: 1200px;margin-left: 30%;border-radius: 5%;left: 10%;position:absolute;bottom: 30%;" v-if="vrai==true" >
        <div>
                <img src="./../../OkIconne.png" alt="" height="35%" width="27%" style="margin-left: 35%;position: absolute;bottom: 80%;">
        </div>
        <div class="card-header text-bg-danger text-center fw-bold py-3 fs-5" style="border-top-left-radius: 0.8rem; border-top-right-radius: 0.8rem;">
        </div>
        <div class="bg-light p-3 mb-4" style="height: 80px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:black; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            SUCCES 
        </div>
        <div class="bg-light p-3 mb-4" style="height: 20px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:mediumseagreen; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            Authentification
        </div>
    </div>
  </div>
        <!---
                                                  ECHEC LOGIN                 
        -->
        <!---           Ajout succes
        -->
        <div class="card shadow" style="max-width: 1200px;margin-left: 30%;border-radius: 5%;left: 10%;position:absolute;bottom: 30%;" v-if="ajoutsucces==true" >
        <div>
                <img src="./../../OkIconne.png" alt="" height="35%" width="27%" style="margin-left: 35%;position: absolute;bottom: 80%;">
        </div>
        <div class="card-header text-bg-danger text-center fw-bold py-3 fs-5" style="border-top-left-radius: 0.8rem; border-top-right-radius: 0.8rem;">
        </div>
        <div class="bg-light p-3 mb-4" style="height: 80px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:black; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            SUCCES 
        </div>
        <div class="bg-light p-3 mb-4" style="height: 20px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:mediumseagreen; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            Inscription
        </div>
  </div>

  </div>
  <div class="container feno" v-if="connex==false">
    <form @submit.prevent="Inscrire" >
            <div class="modalTitle">
              <h2 class="text-center alert">Inscription </h2>
              <div class="form-floating mb-3">
                <input  placeholder="Nom" required class="form-control" type="text" v-model="nom" />
                <label class="text text-dark" >Nom</label>
              </div> 
              <div class="form-floating mb-3">
                <input  placeholder="Prenoms" required class="form-control" type="text" v-model="prenom" />
                <label class="text text-dark" >Prenom</label>
              </div> 
              <div class="form-floating mb-3">
                <input  placeholder="Gmail" required class="form-control" type="email" v-model="gmail" />
                <label class="text text-dark" >Gmail</label>
              </div> 
              <div class="form-floating mb-3">
                <input  placeholder="Password" required class="form-control" type="password" v-model="password2" />
                <label class="text text-dark" >Password</label>
              </div> 
              <button type="submit" class="btn btn-success con"> S'inscrire </button><br><br>
              <span id="lien" class="alert">
              Deja un Compte? <a class="alert ins " @click="Revenir"> Connexion</a>
            </span>
            </div>
      <div class="card shadow" style="max-width: 1200px;margin-left: 30%;border-radius: 5%;left: 10%;position:absolute;bottom: 30%;" v-if="faux==false">
        <div>
                <img src="C:\Users\Administrator\Desktop\vue-project Tendry - Copy\ErrorMessage.png" alt="" height="30%" width="22%" style="margin-left: 40%;position: absolute;bottom: 80%;">
        </div>
        <div class="card-header text-bg-danger text-center fw-bold py-3 fs-5" style="border-top-left-radius: 0.8rem; border-top-right-radius: 0.8rem;">
        </div>
        <div class="bg-light p-3 mb-4" style="height: 80px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:red; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            ECHEC
        </div>
        <div class="bg-light p-3 mb-4" style="height: 20px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:black; font-size: 1rem;background-color:white;width: 300px;margin-bottom: 50%;">
            Mot de passe  ou Gmail incorrect
        </div>
      </div>
      <div class="card shadow" style="max-width: 1200px;margin-left: 30%;border-radius: 5%;left: 10%;position:absolute;bottom: 30%;" v-if="ajoutsucces==true">
        <div>
                <img src="./../../OkIconne.png" alt="" height="35%" width="27%" style="margin-left: 35%;position: absolute;bottom: 80%;">
        </div>
        <div class="card-header text-bg-danger text-center fw-bold py-3 fs-5" style="border-top-left-radius: 0.8rem; border-top-right-radius: 0.8rem;">
        </div>
        <div class="bg-light p-3 mb-4" style="height: 80px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:black; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            SUCCES 
        </div>
        <div class="bg-light p-3 mb-4" style="height: 20px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:mediumseagreen; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            Inscription
        </div>
             <button type="button" class="btn btn-danger w-6 mb-20 py-6 fw-bold" style="background-color: seagreen;"@click="fermer">OK</button>

        </div>
      </form>
  </div>
  
</template>
<style>
/*h2{ 
  font-size: 300%;
}
.modalTitle
{
  width: 60%;
  text-align: center;
  height: 30%;
  margin-left: 30%;
  background-color:aliceblue;
  margin-top: 20%;
}
label{
  color: seagreen;
}
#lien
{
  color: black;
  margin-left: 35%;
} */
 #image
 {
  width: 130%;
  background-color: blue;
  


 }
 .feno
 {
  margin-top: 10%;
  background-color:darkcyan
 }
 
 .form
 {
  margin-top: 5%;
 }
 @media screen and (max-width:990px) {
      .back
      {
        display: none;
        
      }
  
 }
 h2{
  color: white;
 }
 .ins
 {
  color: rgba(0, 255, 45, 0.8);
  font-size: 200%;
 }
 
 
</style>
<script setup>

import { ref } from 'vue'
import axios from 'axios'
import router from '@/router'
const br = ref(false)
const vrai = ref(false)
const faux  = ref(true)
const connex = ref(true)
const nameb = ref('')
const password = ref('')
const nom = ref('')
const prenom = ref('')
const gmail = ref('')
const password2 = ref('')
const ajoutsucces = ref(false);
const ajoutechec = ref(true)

const changerEtat = () =>
{
  connex.value = false;

}
const Revenir = () =>
{
  connex.value = true;

}
const Validation = async () =>
{
  const valide = await axios.post("http://localhost/BackendVueJs/Backend.php?action=valider&gmail="+nameb.value+"&password="+password.value)
  vrai.value = valide.data.succes
  faux.value = valide.data.succes
  if (vrai.value==true)
{
  setTimeout (()=> {
    vrai.value = false;
    router.push('/')
  },2000)
  
}
if (faux.value==false)
{
  setTimeout (()=> {
    faux.value = vrai;
  },2000)
  
}
      
}
const Inscrire = async () =>
{
  const ajout = await axios.post("http://localhost/BackendVueJs/Backend.php?action=userajout&name="+nom.value+"&firstname="+prenom.value+"&gmail="+gmail.value+"&password="+password2.value);
  ajoutsucces.value = ajout.data.succes;
  if (ajoutsucces.value==true)
{
    setTimeout ( () =>
  {
       ajoutsucces.value = false;
       window.location.reload()

  },2000)
}
else{
  ajoutechec.value = false;
}
}

</script>

