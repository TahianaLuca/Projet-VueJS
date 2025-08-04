<template>7\
<div class="card shadow" style="max-width: 400px;margin-left: 30%;border-radius: 5%;left: 10%;position: fixed;margin-top: 12%;" v-if="supprimer" >
            <div class="card-header text-bg-danger text-center fw-bold py-3 fs-5" style="border-top-left-radius: 0.6rem; border-top-right-radius: 0.6rem;">
        Delete profile?
            </div>
    <div class="card-body text-center p-4">
            <div class="bg-light p-3 mb-4" style="height: 90px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color: #888; font-size: 0.9rem;">
            Cette action est irreversible
            </div>
            <div class="bg-light p-10 mb-3" style="height: 30px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color: #888; font-size: 1.2rem;">
              {{ label}}
            </div>
        <button type="button" class="btn btn-danger w-100 mb-3 py-2 fw-bold" @click="ModelSupprimer" >Supprimer</button>
       <button type="button" class="btn btn-link text-secondary w-100 py-2 fw-bold text-decoration-none" @click="ChangerSupRetour" >Annuler</button>
    </div>
</div>


   <div class="blurOpacity"></div>
      <div class="ajoutForm" v-if="showUpdate">
   <div>
    <form @submit.prevent="submitForm2">
      <div class="modalTitle">
        <h2>Modifier Produit </h2>
         <button type="button" class="btn-close" @click="Retourner"></button>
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
        <span class="btn btn-light" @click="Retourner" >Annuler</span>
        <button type="submit" class="btn btn-success"   >Modifier</button>
      </div>
    </form>
  </div>
</div>
  <div v-if="!showUpdate">
    <h1  class="container"   >Liste des Produits</h1> 
  <br><br>
  <h4> 
    <button >
         <RouterLink to="/ajoutLocation"   >
             <img src="C:\Users\Administrator\Desktop\vue-project Tendry - Copy\Add.png"  alt="" class="image" >
         </RouterLink>
    </button>   
  </h4> 
  
  <h5>
      <input type="text" @input="aff" v-model="cherchermodel" style="margin-left: 60%;height: 50%;width:20% ;" > 
    <select class="" v-model="optionrecherche" style="width: 20%;">
        <option value="numeroproduit">numeroproduit</option>
        <option value="design">design</option value="quantite">
        <option>quantite</option>
        <option value="prix">prix</option>
    </select>
  </h5>
  
    <table class="table table-hover"  >
    <tr class="">
      <th>Numero Produit</th>
      <th>Design</th>
      <th>Quantite</th>
      <th>Prix</th>
      <th>Montant</th>
      <th >Actions</th>
    </tr>
    <tr v-for="produ in produits " :key="produ.numeroproduit" >
          <td>{{ produ.numeroproduit }}</td> 
          <td>{{ produ.design }}</td>
          <td>{{ produ.quantite }}</td>
          <td>{{ produ.prix }}</td>
          <td>{{produ.quantite * produ.prix}}</td>
          <td >

       <button @click="modifierState(produ.numeroproduit,produ.design,produ.quantite,produ.prix)" ><img src="C:/Users/Administrator/Desktop/vue-project Tendry - Copy/src/editIcon - Copy.png" alt="" class="image" ></button>
       <button @click="ChangerSup();Suprimerid(produ.numeroproduit)"><img src="C:/Users/Administrator/Desktop/vue-project Tendry - Copy/iconeCorbeille.png" alt=""  class="image" @click="changerState"></button>
      </td>
    </tr>
  </table>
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
            Modification
        </div>
    <button type="button" class="btn btn-danger w-6 mb-20 py-6 fw-bold" style="background-color: seagreen;"@click="fermer">OK</button>

</div>
<div class="card shadow" style="max-width: 1200px;margin-left: 30%;border-radius: 5%;left: 10%;position:absolute;bottom: 30%;" v-if="SupEtat==false">
        <div>
                <img src="C:\Users\Administrator\Desktop\vue-project Tendry - Copy\ErrorMessage.png" alt="" height="30%" width="22%" style="margin-left: 40%;position: absolute;bottom: 80%;">
        </div>
        <div class="card-header text-bg-danger text-center fw-bold py-3 fs-5" style="border-top-left-radius: 0.8rem; border-top-right-radius: 0.8rem;">
        </div>
        <div class="bg-light p-3 mb-4" style="height: 80px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:red; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            ECHEC
        </div>
        <div class="bg-light p-3 mb-4" style="height: 20px; border-radius: 0.3rem; display: flex; align-items: center; justify-content: center; color:black; font-size: 1.2rem;background-color:white;width: 300px;margin-bottom: 50%;">
            Modification 
        </div>
    <button type="button" class="btn btn-danger w-6 mb-20 py-6 fw-bold" @click="SupEtat=true" >OK</button>
</div>
</template>

<script setup>

const showUpdate = ref(false)
const Liste = ref([])
const numeroprod = ref('')
const design = ref('')
const quantite = ref('')
const prix= ref('')
const produits = ref([])
const valeurs = ref([])
const supprimer = ref(false)
const label = ref('')
const cherchermodel = ref('')
const message = ref('')
const optionrecherche = ref('')
const etat = ref(false)
const SupEtat = ref(true)

import axios  from 'axios';
import { onMounted} from 'vue';
import { ref } from 'vue';
import router from './../router'


        const modifierState = (num,des,quant,prixval) =>
        {
          numeroprod.value = num
          design.value = des
          quantite.value = parseInt(quant)
          prix.value = prixval
          showUpdate.value = true
          return showUpdate.value
        }
        const aff = async () =>
        {
          const response = await axios.get("http://localhost/BackendVueJs/Backend.php?action=lister&search="+cherchermodel.value+"&option="+optionrecherche.value);
          produits.value = response.data;
          
        }
        const fermer =() =>
        {
          etat.value= false;
          window.location.reload()
        }
          


              const Retourner = () =>
              {
                showUpdate.value = false
                return showUpdate.value
              }


                
                  onMounted(async () =>
                  {
                    try{
                      const response = await axios.get("http://localhost/BackendVueJs/Backend.php?action=lister&search="+cherchermodel.value+"&option="+optionrecherche.value);
                      produits.value = response.data
                    }
                    catch (error)
                    {
                    console.error("Erreur de chargement des donnees",error)
                    }
                    
                  })
                          const submitForm2 = async () =>
                          {
                            const modifier= await axios.post("http://localhost/BackendVueJs/Backend.php?action=modifier&numprod2="+numeroprod.value+"&design2="+design.value+"&quantite2="+parseInt(quantite.value)+"&prix2="+parseInt(prix.value));
                              showUpdate.value = false;
                              etat.value = modifier.data.succes;
                              SupEtat.value = modifier.data.succes;
                          }
                             const ChangerSup = () =>
                             {
                                 supprimer.value = true
                                return supprimer.value

                             }
                             const ChangerSupRetour = () =>
                             {
                                 supprimer.value = false
                                return supprimer.value

                             }
                                const Suprimerid = (im) =>
                                {
                                  label.value = im
                                }
                                const ModelSupprimer = () =>
                                {
                                  
                                    axios.delete("http://localhost/BackendVueJs/Backend.php?action=supprime&suppGET="+label.value)
                                    ChangerSupRetour()
                                    router.push('/sup')
                                    setTimeout(
                                      {
                                        reload

                                      },1000
                                    )
                                    
                                    
                                }
                              
</script>

                      <style scoped>
                      td{
                        color:black
                      }
                      th{
                        color:darkcyan
                      }

                      .image{
                        height: 40px;
                        width: 40px;
                        background-color: transparent;
                        border-color: transparent;
                        color: transparent;
                      }
                      </style>