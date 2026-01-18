<template>
  <div class="print-header-footer" v-if="printMode">
    <div class="print-header" style="text-align: center; margin-bottom: 20px">
      <h2>DOFFOU CORPORATE</h2>
      <p>Commercialisation de soncassés et de sable lagunaire</p>
      <p>Téléphone : +229 0196563671</p>
    </div>

    <div
      class="print-footer"
      style="
        position: fixed;
        bottom: 20px;
        width: 100%;
        text-align: center;
        font-size: 0.9em;
        color: #555;
      "
    >
      <p>Merci pour votre confiance</p>
      <p>Rapport réalisé avec l'application DOFFC</p>
    </div>
  </div>
</template>

<script>
export default {
  name: "PrintHeaderFooter",
  props: {
    printMode: { type: Boolean, required: true },
  },
};
</script>

<style scoped>
@media print {
  .print-header-footer {
    position: relative;
  }
}
</style>
