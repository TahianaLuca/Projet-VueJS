<template>
    <form>
    <input type="text" v-model="username" >
    <input type="password"v-model="passkey">
    <button type="submit">Connexion</button>

    </form>
   

</template>
<script >
const username = ref('')
const passkey = ref('')
</script>