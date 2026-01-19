<template>
    <div>
      <h1>Welcome Page</h1>
      <p>Go to the <Link :href="route('helpdesk')">Helpdesk</Link></p>
    </div>
  </template>
  
  <script>
  import { Link } from '@inertiajs/vue3';

  export default {
    name: "Home",
    components: { Link }

  };
  </script>

