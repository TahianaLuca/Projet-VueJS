import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import BilanView from '../views/BilanView.vue'
import AjoutLoc from '@/views/AjoutLoc.vue'
import Modifier from '../views/Modifier.vue'
import layoutSucces from './../views/AlertSucces.vue'
import Supprimer from './../views/Supprimer.vue'
import Histo from './../../src/views/appelhisto.vue'
import Login from './../views/Login.vue'
const routes = [
  {
    path: '/',
    name: 'Home',
    component: HomeView,
  },
  {
    path : '/log',
    name : 'Login',
    component : Login,
    meta : {hideNavBar:true ,hideFooter:true}
  }
  ,
  {
    path : '/succes',
    name : 'Success',
    component : layoutSucces
  },
  {
    path : '/histo',
    name : 'Histogramme',
    component : Histo
  }
  ,
  {
    path : '/sup',
    name : 'Supprimer',
    component : Supprimer
  }
  ,
  {
    path:'/Modifier',
    name:'Modifier',
    component:Modifier,
    props:true
  },
  {
    path: '/bilanLocation',
    name: 'Bilan',
    component: BilanView
  },
  {
    path: '/AjoutLocation',
    name: 'Ajout',
    component: AjoutLoc
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
});

export default router
