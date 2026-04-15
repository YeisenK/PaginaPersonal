<?php /* Global navbar — incluido por layout.php e index.php */ ?>
<nav>
  <a href="/" class="nav-logo">YK<span>.</span></a>
  <input type="checkbox" id="nav-toggle" aria-label="Abrir menú">
  <label for="nav-toggle" class="nav-burger" aria-hidden="true"><span></span></label>
  <ul class="nav-links" id="nav-links">
    <li><a href="/#about">About</a></li>
    <li><a href="/#projects">Projects</a></li>
    <li><a href="/blog/">Blog</a></li>
    <li><a href="/icpc/icpc.php">ICPC</a></li>
    <li><a href="/icpc/problemset.php">Problemario</a></li>
    <li><a href="/#contact">Contact</a></li>
  </ul>
</nav>
<script>
(function(){
  var t = document.getElementById('nav-toggle');
  document.querySelectorAll('#nav-links a').forEach(function(a){
    a.addEventListener('click', function(){ if (t) t.checked = false; });
  });
})();
</script>
