

<aside id="default-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0 border-r" aria-label="Sidebar">
   <div class="h-full py-4 overflow-y-auto bg-gray-100 flex flex-col">
      <ul class="flex-1 space-y-2.5 font-medium">
         <li class="border-b mb-4">
            <a href="/" class="sm:py-6 py-4 grid place-items-center">
                <img src="assets/images/logo.png" alt="Imagine Web's Logo">
            </a>
         </li>
         <li class="ms:px-6 px-4">
            <a href="/" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "servers" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <svg class="shrink-0 size-6 transition-colors duration-75 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M6 13h12c1.886 0 2.828 0 3.414.586S22 15.114 22 17s0 2.828-.586 3.414S19.886 21 18 21H6c-1.886 0-2.828 0-3.414-.586S2 18.886 2 17s0-2.828.586-3.414S4.114 13 6 13M6 3h12c1.886 0 2.828 0 3.414.586S22 5.114 22 7s0 2.828-.586 3.414S19.886 11 18 11H6c-1.886 0-2.828 0-3.414-.586S2 8.886 2 7s0-2.828.586-3.414S4.114 3 6 3" opacity="0.5"/><path fill="currentColor" d="M10.25 7a.75.75 0 0 1 .75-.75h7a.75.75 0 0 1 0 1.5h-7a.75.75 0 0 1-.75-.75m-5 0A.75.75 0 0 1 6 6.25h2a.75.75 0 0 1 0 1.5H6A.75.75 0 0 1 5.25 7m5 10a.75.75 0 0 1 .75-.75h7a.75.75 0 0 1 0 1.5h-7a.75.75 0 0 1-.75-.75m-5 0a.75.75 0 0 1 .75-.75h2a.75.75 0 0 1 0 1.5H6a.75.75 0 0 1-.75-.75"/></svg>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Servers</span>
               <span class="inline-flex items-center justify-center size-5 text-[0.7rem] font-bold rounded-full bg-destructive/90 !text-white">1</span>
            </a>
         </li>
         <li class="ms:px-6 px-4">
            <a href="/file-comparison" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "file_comparison" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <svg class="shrink-0 size-6 transition-colors duration-75 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M10 22h4c3.771 0 5.657 0 6.828-1.172S22 17.771 22 14v-.437c0-.873 0-1.529-.043-2.063h-4.052c-1.097 0-2.067 0-2.848-.105c-.847-.114-1.694-.375-2.385-1.066c-.692-.692-.953-1.539-1.067-2.386c-.105-.781-.105-1.75-.105-2.848l.01-2.834q0-.124.02-.244C11.121 2 10.636 2 10.03 2C6.239 2 4.343 2 3.172 3.172C2 4.343 2 6.229 2 10v4c0 3.771 0 5.657 1.172 6.828S6.229 22 10 22" clip-rule="evenodd" opacity="0.5"/><path fill="currentColor" d="M5.453 15.487a.75.75 0 0 0 0 1.026l1.875 2a.75.75 0 0 0 1.094-1.026l-.69-.737H11a.75.75 0 0 0 0-1.5H7.731l.691-.737a.75.75 0 0 0-1.094-1.026zM11.51 2.26l-.01 2.835c0 1.097 0 2.066.105 2.848c.114.847.375 1.694 1.067 2.385c.69.691 1.538.953 2.385 1.067c.781.105 1.751.105 2.848.105h4.052q.02.232.028.5H22c0-.268 0-.402-.01-.56a5.3 5.3 0 0 0-.958-2.641c-.094-.128-.158-.204-.285-.357C19.954 7.494 18.91 6.312 18 5.5c-.81-.724-1.921-1.515-2.89-2.161c-.832-.556-1.248-.834-1.819-1.04a6 6 0 0 0-.506-.154c-.384-.095-.758-.128-1.285-.14z"/></svg>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">File Comparison</span>
            </a>
         </li>
         <li class="ms:px-6 px-4">
            <a href="/notification" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "notifications" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <svg class="shrink-0 size-6 transition-colors duration-75 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M18.75 9v.704c0 .845.24 1.671.692 2.374l1.108 1.723c1.011 1.574.239 3.713-1.52 4.21a25.8 25.8 0 0 1-14.06 0c-1.759-.497-2.531-2.636-1.52-4.21l1.108-1.723a4.4 4.4 0 0 0 .693-2.374V9c0-3.866 3.022-7 6.749-7s6.75 3.134 6.75 7" opacity="0.5"/><path fill="currentColor" d="M7.243 18.545a5.002 5.002 0 0 0 9.513 0c-3.145.59-6.367.59-9.513 0"/></svg>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Notifications</span>
            </a>
         </li>
         <li class="ms:px-6 px-4">
            <a href="/system-search" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "system_search" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <svg class="shrink-0 size-6 transition-colors duration-75 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M10 20h3.627a5.25 5.25 0 1 1 8.369-6.34Q22 12.9 22 12c0-.442 0-1.608-.002-2H2.002C2 10.392 2 11.558 2 12c0 3.771 0 5.657 1.172 6.828S6.229 20 10 20" opacity="0.5"/><path fill="currentColor" d="M5.25 16a.75.75 0 0 1 .75-.75h4a.75.75 0 0 1 0 1.5H6a.75.75 0 0 1-.75-.75"/><path fill="currentColor" fill-rule="evenodd" d="M17.75 14.5a2.25 2.25 0 1 0 0 4.5a2.25 2.25 0 0 0 0-4.5M14 16.75a3.75 3.75 0 1 1 6.879 2.068l.901.902a.75.75 0 1 1-1.06 1.06l-.902-.901A3.75 3.75 0 0 1 14 16.75" clip-rule="evenodd"/><path fill="currentColor" d="M9.995 4h4.01c3.781 0 5.672 0 6.846 1.116c.846.803 1.083 1.96 1.149 3.884v1H2V9c.066-1.925.303-3.08 1.149-3.884C4.323 4 6.214 4 9.995 4"/></svg>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">System Search</span>
            </a>
         </li>
         <li class="ms:px-6 px-4">
            <a href="/permission" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "permissions" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <svg class="shrink-0 size-6 transition-colors duration-75 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"><defs><mask id="ipTPermissions0"><g fill="none" stroke="#fff" stroke-linecap="round" stroke-width="4"><path stroke-linejoin="round" d="M20 10H6a2 2 0 0 0-2 2v26a2 2 0 0 0 2 2h36a2 2 0 0 0 2-2v-2.5"/><path d="M10 23h8m-8 8h24"/><circle cx="34" cy="16" r="6" fill="#555555" stroke-linejoin="round"/><path stroke-linejoin="round" d="M44 28.419C42.047 24.602 38 22 34 22s-5.993 1.133-8.05 3"/></g></mask></defs><path fill="currentColor" d="M0 0h48v48H0z" mask="url(#ipTPermissions0)"/></svg>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Permissions</span>
            </a>
         </li>
         <li class="ms:px-6 px-4">
            <a href="/migration-panel" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "migration_panel" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <svg class="shrink-0 size-6 transition-colors duration-75 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><path fill="currentColor" d="M26 2H6a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h9v6.17l-2.59-2.58L11 15l5 5l5-5l-1.41-1.41L17 16.17V10h9a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2M6 4h4v4H6zm20 4H12V4h14zm0 14H6a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2h20a2 2 0 0 0 2-2v-4a2 2 0 0 0-2-2M6 24h14v4H6zm20 4h-4v-4h4z"/></svg>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Migration Panel</span>
            </a>
         </li>
         <li class="ms:px-6 px-4">
            <a href="/backup" class="flex items-center py-2 px-2.5 rounded-lg group <?= $active === "backups" ? "bg-primary/60 [&_*]:text-primary-foreground hover:bg-primary/80 active" : "hover:bg-gray-300/60 hover:[&_*]:text-gray-700" ?>">
               <svg class="shrink-0 size-6 transition-colors duration-75 text-gray-500" xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36"><path fill="currentColor" d="M6 22h24v2H6z" class="clr-i-outline--badged clr-i-outline-path-1--badged"/><path fill="currentColor" d="M26 26h4v2h-4z" class="clr-i-outline--badged clr-i-outline-path-2--badged"/><path fill="currentColor" d="m18 19.84l6.38-6.35A1 1 0 1 0 23 12.08L19 16V4a1 1 0 1 0-2 0v12l-4-3.95a1 1 0 0 0-1.41 1.42Z" class="clr-i-outline--badged clr-i-outline-path-3--badged"/><path fill="currentColor" d="M30.87 13.45a8 8 0 0 1-.87.05a7.46 7.46 0 0 1-3.35-.8a3 3 0 0 1-.24 1.3h2.54c1.05 2.94 2.77 7.65 3.05 8.48V30H4v-7.52C4.28 21.65 7.05 14 7.05 14h2.53a3 3 0 0 1-.14-2H7.07a1.92 1.92 0 0 0-1.9 1.32C2 22 2 22.1 2 22.33V30a2 2 0 0 0 2 2h28a2 2 0 0 0 2-2v-7.67c0-.23 0-.33-3.13-8.88" class="clr-i-outline--badged clr-i-outline-path-4--badged"/><circle cx="30" cy="6" r="5" fill="currentColor" class="clr-i-outline--badged clr-i-outline-path-5--badged clr-i-badge"/><path fill="none" d="M0 0h36v36H0z"/></svg>
               <span class="flex-1 ms-3 font-semibold whitespace-nowrap transition-colors duration-75 text-gray-500">Backups</span>
            </a>
         </li>
      </ul>
      <div class="text-center">
         <p class="text-xs text-muted-foreground">&copy; <?php echo date('Y'); ?> Imagine Web LLC</p>
      </div>
   </div>
</aside>