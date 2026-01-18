<!-- src/components/ClientForm.vue -->
<template>
  <div class="modal">
    <h3>{{ editingClient ? "Modifier un client" : "Ajouter un client" }}</h3>
    <form @submit.prevent="submitClient">
      <label for="name">Nom</label>
      <input id="name" v-model="clientForm.name" required />
      <label for="phone">Téléphone</label>
      <input id="phone" v-model="clientForm.phone" />
      <label for="email">Email</label>
      <input id="email" v-model="clientForm.email" />
      <button type="submit">
        {{ editingClient ? "Enregistrer" : "Ajouter" }}
      </button>
      <button type="button" @click="$emit('close')">Annuler</button>
    </form>
  </div>
</template>

<script>
import axios from "axios";
import { mapGetters } from "vuex";

export default {
  name: "ClientForm",
  props: {
    client: { type: Object, default: null },
  },
  data() {
    return {
      clientForm: {
        name: "",
        phone: "",
        email: "",
      },
      editingClient: null,
    };
  },
  computed: {
    ...mapGetters(["token"]),
  },
  watch: {
    client(newClient) {
      if (newClient) {
        this.editingClient = newClient;
        this.clientForm = { ...newClient };
      }
    },
  },
  created() {
    if (this.client) {
      this.editingClient = this.client;
      this.clientForm = { ...this.client };
    }
  },
  methods: {
    async submitClient() {
      try {
        const headers = {
          Authorization: `Bearer ${this.token}`,
          "Content-Type": "application/json",
        };
        const action = this.editingClient ? "update" : "create";
        const body = {
          action,
          name: this.clientForm.name,
          phone: this.clientForm.phone,
          email: this.clientForm.email,
        };
        if (this.editingClient) body.id = this.editingClient.id;
        const res = await axios.post("/api/clients.php", body, { headers });
        if (res.data.success) {
          this.$emit("saved");
          this.$emit("close");
        } else {
          alert(res.data.message || "Erreur sauvegarde client");
        }
      } catch (error) {
        alert("Erreur serveur");
      }
    },
  },
};
</script>
