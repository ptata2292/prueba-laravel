<template>
  <div class="layout">
    <header class="header">
      <div class="container">
        <h1>Quotes App</h1>
      </div>
    </header>
    <main class="container">
      <router-view></router-view>
    </main>
  </div>
</template>

<style scoped>
.header {
  background: white;
  box-shadow: 0 1px 3px rgba(0,0,0,0.1);
  padding: 1rem 0;
  margin-bottom: 2rem;
}
.container {
  max-width: 800px;
  margin: 0 auto;
  padding: 0 1rem;
}
h1 {
  margin: 0;
  color: var(--primary);
}
</style>
