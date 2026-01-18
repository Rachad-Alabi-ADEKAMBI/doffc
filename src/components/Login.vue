<template>
  <div class="login-wrapper">
    <div class="login-card">
      <!-- Logo -->
      <div class="logo">
        <img src="@/assets/logo.png" alt="DOFFC Logo" />
      </div>

      <h2>Connexion</h2>

      <form @submit.prevent="login">
        <label for="identifier">Nom d'utilisateur</label>
        <input
          id="identifier"
          v-model="identifier"
          type="text"
          autocomplete="username"
          required
        />

        <label for="password">Mot de passe</label>
        <div class="password-wrapper">
          <input
            id="password"
            :type="showPassword ? 'text' : 'password'"
            v-model="password"
            autocomplete="current-password"
            required
          />
          <span class="toggle-eye" @click="showPassword = !showPassword">
            {{ showPassword ? "🙈" : "👁️" }}
          </span>
        </div>

        <button type="submit" :disabled="loading">
          {{ loading ? "Connexion..." : "Se connecter" }}
        </button>
      </form>
      <br />

      <p>
        DOFFC 2026 ® <br />
        Built with Blood, Sweat and Tears by
        <a
          href="https://rachad-alabi-adekambi.github.io/portfolio/"
          style="color: #0a305a; font-weight: bold; text-decoration: none"
          >RA</a
        >
      </p>

      <p v-if="message" :class="{ error: isError, success: !isError }">
        {{ message }}
      </p>
    </div>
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
      isError: false,
      loading: false,
      showPassword: false,
    };
  },
  methods: {
    ...mapActions(["saveToken"]),

    async login() {
      this.message = "";
      this.isError = false;
      this.loading = true;

      try {
        const response = await axios.post("login.php", {
          identifier: this.identifier,
          password: this.password,
        });

        if (response.data?.token) {
          await this.saveToken(response.data.token);
          this.message = response.data.message || "Connexion réussie";
          setTimeout(() => this.$router.push("/expenses"), 500);
        } else {
          this.isError = true;
          this.message =
            response.data.error ||
            response.data.message ||
            "Erreur de connexion";
        }
      } catch (error) {
        this.isError = true;
        this.message = "Impossible de contacter le serveur";
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.login-wrapper {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #1d5ba1, #0a305a);
}

.login-card {
  background: white;
  width: 100%;
  max-width: 380px;
  margin: 0 16px; /* 👈 essentiel pour mobile */
  padding: 24px;
  border-radius: 10px;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.logo {
  display: flex;
  justify-content: center;
  margin-bottom: 10px;
}

.logo img {
  width: 100%;
  max-width: 120px;
  height: auto;
}

h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #333;
}

form {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

label {
  font-weight: 500;
}

input {
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 14px;
}

input:focus {
  outline: none;
  border-color: #2c67aa;
}

.password-wrapper {
  position: relative;
}

.toggle-eye {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  user-select: none;
}

button {
  margin-top: 10px;
  padding: 12px;
  background: #073b77;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
}

button:hover:not(:disabled) {
  background: #105091;
}

button:disabled {
  background: #ccc;
  cursor: not-allowed;
}

p {
  margin-top: 15px;
  padding: 10px;
  text-align: center;
  border-radius: 6px;
}

.error {
  background: #fee;
  color: #c33;
}

.success {
  background: #efe;
  color: #2a7;
}

@media (max-width: 480px) {
  h2 {
    font-size: 20px;
  }

  input {
    font-size: 15px;
  }

  button {
    font-size: 15px;
  }
}
</style>
