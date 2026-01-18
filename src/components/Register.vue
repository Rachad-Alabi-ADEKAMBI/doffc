<template>
  <div class="container">
    <h2>Inscription</h2>
    <form @submit.prevent="register">
      <label for="username">Nom d'utilisateur</label>
      <input id="username" v-model="username" required />

      <label for="email">Email</label>
      <input id="email" type="email" v-model="email" required />

      <label for="password">Mot de passe</label>
      <input id="password" type="password" v-model="password" required />

      <button type="submit" :disabled="loading">S'inscrire</button>
    </form>
    <p v-if="message" :class="{ success: success, error: !success }">
      {{ message }}
    </p>
  </div>
</template>

<script>
import axios from "axios";
export default {
  name: "Register",
  data() {
    return {
      username: "",
      email: "",
      password: "",
      message: "",
      success: false,
      loading: false,
    };
  },
  methods: {
    async register() {
      this.message = "";
      this.success = false;
      this.loading = true;
      try {
        const response = await axios.post("/api/register.php", {
          username: this.username,
          email: this.email,
          password: this.password,
        });
        if (response.data.success) {
          this.message =
            "Inscription réussie. Redirection vers la connexion...";
          this.success = true;
          setTimeout(() => {
            this.$router.push("/login");
          }, 1500);
        } else {
          this.message =
            response.data.message || "Erreur lors de l'inscription.";
        }
      } catch (error) {
        this.message = error.response?.data?.message || "Erreur serveur.";
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.success {
  color: var(--success-color);
}
.error {
  color: var(--danger-color);
}
</style>
