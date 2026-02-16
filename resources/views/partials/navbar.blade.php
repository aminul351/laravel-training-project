<nav style="padding:10px; background:#f5f5f5;">
    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a> |
    <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">About</a> |
    <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a>
</nav>

<style>
    .active {
        font-weight: bold;
        color: red;
    }
</style>
