<template>
  <div class="container">
    <h2>Connexion</h2>
    <form @submit.prevent="login">
      <label for="identifier">Nom d'utilisateur ou email</label>
      <input id="identifier" v-model="identifier" required />

      <label for="password">Mot de passe</label>
      <input id="password" type="password" v-model="password" required />

      <button type="submit" :disabled="loading">Se connecter</button>
    </form>
    <p v-if="message" :class="{ error: true }">{{ message }}</p>
  </div>
</template>

<script>
import axios from "../axios";
import { mapActions } from "vuex";

export default {
  name: "Login",
  data() {
    return {
      identifier: "",
      password: "",
      message: "",
      loading: false,
    };
  },
  methods: {
    ...mapActions(["saveToken"]),
    async login() {
      this.message = "";
      this.loading = true;
      try {
        const requestData = {
          identifier: this.identifier, // champ correct pour ton backend
          password: this.password,
        };

        // Affiche les données envoyées
        console.log("Requête envoyée :", requestData);

        // Affiche l'URL utilisée par axios
        console.log("URL axios :", axios.defaults.baseURL + "login.php");

        // Envoi de la requête
        const response = await axios.post("login.php", requestData);

        if (response.data.token) {
          this.saveToken(response.data.token);
          this.$router.push("/dashboard");
        } else {
          this.message = response.data.message || "Erreur de connexion.";
        }
      } catch (error) {
        console.log("Erreur complète :", error); // Pour déboguer côté Vue
        this.message = error.response?.data?.message || "Erreur serveur.";
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.error {
  color: var(--danger-color);
}
</style>
