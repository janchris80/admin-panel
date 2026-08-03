<header class="px-4 sm:ml-64 flex items-center justify-between border-b h-16 bg-white shadow-sm">
  <div class="flex items-center">
      <h1 class="text-xl font-semibold text-gray-800">Admin Panel</h1>
  </div>
  
  <div class="flex items-center gap-x-4">
    <!-- User dropdown -->
    <div class="relative">
      <button id="userDropdown" class="flex items-center gap-x-2 text-sm text-gray-700 hover:text-gray-900 focus:outline-none">
        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold">
          <?php 
          $user = \CoreOld\Session::get('user');
          echo $user ? strtoupper(substr($user['name'], 0, 1)) : 'U';
          ?>
        </div>
        <span class="hidden md:block"><?= $user['name'] ?? 'User' ?></span>
        <i class="fas fa-chevron-down text-xs"></i>
      </button>
      
      <!-- Dropdown menu -->
      <div id="userDropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
        <a href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
          <i class="fas fa-user mr-2"></i>Profile
        </a>
        <a href="/settings" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
          <i class="fas fa-cog mr-2"></i>Settings
        </a>
        <hr class="my-1">
        <a href="/logout" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
          <i class="fas fa-sign-out-alt mr-2"></i>Logout
        </a>
      </div>
    </div>
  </div>
</header>

<script>
// Toggle user dropdown
document.getElementById('userDropdown').addEventListener('click', function() {
  const menu = document.getElementById('userDropdownMenu');
  menu.classList.toggle('hidden');
});

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
  const dropdown = document.getElementById('userDropdown');
  const menu = document.getElementById('userDropdownMenu');
  
  if (!dropdown.contains(event.target)) {
    menu.classList.add('hidden');
  }
});
</script>
