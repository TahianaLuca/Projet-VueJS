<!-- eslint-disable no-unused-vars -->
<template>
    <div class="app">
      <header>
      
    </header>
    <div class="header container-fluid">
      <table class="nav-bar navbar-expand-lg navbar-light bg-light" style="width: 500%;padding-left: 300%;" v-if="$route.path!=='/log'">
        <div class="container-fluid">
       
        <th class="nav-item" >
          <router-link to="/"  > <img src="./../boxproduit.png" alt="" height="50px">Listage et mis a jour</router-link>
        </th>

        <th class="nav-item">
          <router-link  class="nav-link active rounded-pill px-4" to="/histo" ><img src="../chartvraie.png" alt="">histogramme</router-link>
        </th>
        <th class="nav-item ">
          <router-link to="/bilanLocation" class="nav-link active rounded-pill px-4"><img src="../bilan.png" alt="" height="40px"> Bilan </router-link>
        </th>
        <th><router-link to="/log"><span class="btn btn-danger w-9 mb-13 py-6 fw-bold">Deconnexion</span></router-link></th>
        </div>
      </table>
    </div>
      <div class="container">
        <h1 class="title" v-if="$route.path!=='/log'">Gestion de Produits</h1>
        <router-view  />
      </div>
    </div>
    
</template>
<style>
</style>



