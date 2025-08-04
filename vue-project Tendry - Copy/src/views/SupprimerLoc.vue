<template>
<div class="blurOpacity"></div>
<div class="suppressionForm">
    <div>
        <form @submit.prevent="submitForm">
            <div class="modalTitle">
                <h2>Suppréssion Location</h2>
                <button type="button" class="btn-close" @click="fermerDelete"></button>
            </div>
            <p>Etes-vous sur de procéder?</p>
            <p>Numero du location: {{ numlocA }}</p>
            <div class="hstack gap-2 justify-content-end">
                <span class="btn btn-light" @click="fermerDelete">Non</span>
                <button type="submit" class="btn btn-success">Oui</button>
            </div>
        </form>
    </div>
</div>
</template>

<script setup>
import { ref, defineEmits, defineProps } from 'vue'
import axios from 'axios'


</script>

<style>

</style>

