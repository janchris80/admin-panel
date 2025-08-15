<aside id="default-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0 border-r" aria-label="Sidebar">
   <div class="h-full py-4 overflow-y-auto bg-gray-100 flex flex-col">
      <ul class="flex-1 space-y-2.5 font-medium">
         <li class="border-b mb-4">
            <a href="/" class="sm:py-6 py-4 grid place-items-center">
                <div class="h-12 w-12 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shield-alt text-white text-2xl"></i>
                </div>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/dashboard" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "dashboard" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-tachometer-alt shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Dashboard</span>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/users" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "users" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-users shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Users</span>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/servers" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "servers" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-server shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Servers</span>
               <span class="inline-flex items-center justify-center size-5 text-[0.7rem] font-bold rounded-full bg-destructive/90 !text-white">1</span>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/file-comparison" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "file_comparison" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-file-code shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">File Comparison</span>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/notifications" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "notifications" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-bell shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Notifications</span>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/system-search" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "system_search" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-search shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">System Search</span>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/permissions" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "permissions" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-shield-alt shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Permissions</span>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/migration-panel" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "migration_panel" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-database shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Migration Panel</span>
            </a>
         </li>
         
         <li class="ms:px-6 px-4">
            <a href="/backups" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "backups" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <i class="fas fa-download shrink-0 size-6 transition-colors duration-75 text-gray-500"></i>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Backups</span>
            </a>
         </li>
      </ul>
      
      <div class="text-center">
         <p class="text-xs text-muted-foreground">&copy; <?php echo date('Y'); ?> Admin Panel</p>
      </div>
   </div>
</aside>
