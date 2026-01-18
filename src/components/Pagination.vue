<template>
  <ul class="pagination" v-if="pages > 1">
    <li>
      <button
        :disabled="currentPage === 1"
        @click="changePage(currentPage - 1)"
      >
        «
      </button>
    </li>
    <li v-for="page in pages" :key="page">
      <button
        @click="changePage(page)"
        :class="{ active: page === currentPage }"
      >
        {{ page }}
      </button>
    </li>
    <li>
      <button
        :disabled="currentPage === pages"
        @click="changePage(currentPage + 1)"
      >
        »
      </button>
    </li>
  </ul>
</template>

<script>
export default {
  name: "Pagination",
  props: {
    totalItems: { type: Number, required: true },
    pageSize: { type: Number, default: 10 },
    currentPage: { type: Number, default: 1 },
  },
  computed: {
    pages() {
      return Math.ceil(this.totalItems / this.pageSize);
    },
  },
  methods: {
    changePage(page) {
      if (page >= 1 && page <= this.pages) {
        this.$emit("update:currentPage", page);
      }
    },
  },
};
</script>
