<header class="px-4 sm:ml-64 flex items-center justify-between border-b h-16">
  <div>
      <a href="/logout" class="btn">Logout</a>
  </div>
  <div class="flex items-center gap-x-2">
    <label for="project-select" class="text-sm text-muted-foreground">Project:</label>
    <div class="w-full max-w-sm min-w-[200px]">
      <div class="relative">
        <select
          id="project-select"
          class="w-full bg-transparent placeholder:text-muted-foreground text-sm border border-slate-200 rounded pl-3 pr-8 py-1 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
          <option value="rv-business-tech">Rv Business Tech</option>
        </select>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="h-5 w-5 ml-1 absolute top-1.5 right-1.5 text-muted-foreground">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
        </svg>
      </div>
    </div>
  </div>
</header>