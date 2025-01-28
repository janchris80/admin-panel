<?php
$active = 'server';
$title = 'Home | Imagine Web LLC';
?>
<div class="flex items-center space-x-4 flex-wrap">
    <div class="sm:max-w-[380px] w-full relative">
        <input type="search"
               class="border border-input w-full h-9 rounded-md py-1 pl-3 pr-6 transition-colors text-sm bg-transparent"
               placeholder="Search...">
        <i class="fas fa-search text-gray-500 absolute right-2 top-1/2 transform -translate-y-1/2"></i>
    </div>
    <button class="rounded-md grid place-items-center size-9 border border-input cursor-pointer">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"
                  d="M18.796 4H5.204a1 1 0 0 0-.753 1.659l5.302 6.058a1 1 0 0 1 .247.659v4.874a.5.5 0 0 0 .2.4l3 2.25a.5.5 0 0 0 .8-.4v-7.124a1 1 0 0 1 .247-.659l5.302-6.059c.566-.646.106-1.658-.753-1.658Z"/>
        </svg>
    </button>
</div>
<div class="sm:mt-8 mt-6 flex flex-col space-y-4">
    <!--    <div class="px-3 py-4 rounded-lg bg-primary/10 flex items-center justify-between">-->
    <!--        <div class="flex justify-between basis-[140px]">-->
    <!--            <div class="rounded-full overflow-hidden">-->
    <!--                <img src="assets/images/server-active.png" alt="Active Server" />-->
    <!--            </div>-->
    <!--            <div class="flex flex-col">-->
    <!--                <p class="text-base font-semibold">Talkapoo</p>-->
    <!--                <p class="text-xs text-muted-foreground">198.124.56.135</p>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <div>-->
    <!--            <p class="text-base font-semibold">Health</p>-->
    <!--            <div class="w-32 bg-gray-200 rounded-lg">-->
    <!--                <div class="bg-linear-to-r from-amber-400 to-primary text-[0.625rem] font-medium text-blue-100 text-center p-0.5 leading-none rounded-lg" style="width: 45%"> 45%</div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <div>-->
    <!--            <p class="text-base font-semibold">Site Housed</p>-->
    <!--            <p class="text-xs text-muted-foreground">16</p>-->
    <!--        </div>-->
    <!--        <div>-->
    <!--            <p class="text-base font-semibold">Status</p>-->
    <!--            <div class="rounded-full bg-emerald-500 text-center px-6 py-1">-->
    <!--                <p class="text-[0.7rem] font-semibold text-muted leading-none">Online</p>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <div class="flex items-center space-between">-->
    <!--            <button class="cursor-pointer rounded-full size-9 hover:bg-gray-300 inline-flex items-center justify-center hover:[&>svg]:text-gray-800 transition-colors">-->
    <!--                <svg class="size-6 text-gray-600/90 transition-colors" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M10 21H5c-1.11 0-2-.89-2-2V5c0-1.11.89-2 2-2h14c1.11 0 2 .89 2 2v5.33c-.3-.12-.63-.19-.96-.19c-.37 0-.72.08-1.04.23V5H5v14h5.11l-.11.11zM7 9h10V7H7zm0 8h5.11L14 15.12V15H7zm0-4h9.12l.88-.88V11H7zm14.7.58l-1.28-1.28a.55.55 0 0 0-.77 0l-1 1l2.05 2.05l1-1a.55.55 0 0 0 0-.77M12 22h2.06l6.05-6.07l-2.05-2.05L12 19.94z"/></svg>-->
    <!--            </button>-->
    <!--            <button class="cursor-pointer rounded-full size-9 hover:bg-gray-300 inline-flex items-center justify-center hover:[&>svg]:text-gray-800 transition-colors">-->
    <!--                <svg class="size-6 text-gray-600/90 transition-colors" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><g fill="currentColor"><circle cx="10" cy="15" r="2"/><circle cx="10" cy="10" r="2"/><circle cx="10" cy="5" r="2"/></g></svg>-->
    <!--            </button>-->
    <!--        </div>-->
    <!--    </div>-->

    <?php foreach ($servers as $server): ?>
        <div class="px-3 py-4 rounded-lg bg-amber-200/20 flex items-center justify-between">
            <div class="flex justify-between basis-[140px]">
                <div class="rounded-full overflow-hidden">
                    <img src="assets/images/server-inactive.png" alt="Inactive Server"/>
                </div>
                <div class="flex flex-col">
                    <p class="text-base font-semibold"><?= $server['name'] ?></p>
                    <p class="text-xs text-muted-foreground"><?= $server['host'] ?></p>
                </div>
            </div>
            <div>
                <p class="text-base font-semibold">Health</p>
                <div class="w-32 bg-gray-200 rounded-lg">
                    <div class="bg-linear-to-r from-amber-400 to-primary text-[0.625rem] font-medium text-blue-100 text-center p-0.5 leading-none rounded-lg"
                         style="width: 81%"> 81%
                    </div>
                </div>
            </div>
            <div>
                <p class="text-base font-semibold">Site Housed</p>
                <p class="text-xs text-muted-foreground">16</p>
            </div>
            <div>
                <p class="text-base font-semibold">Status</p>
                <div class="rounded-full bg-red-800 text-center px-6 py-1">
                    <p class="text-[0.7rem] font-semibold text-muted leading-none">Online</p>
                </div>
            </div>
            <div class="flex items-center space-between">
                <button class="cursor-pointer rounded-full size-9 hover:bg-gray-300 inline-flex items-center justify-center hover:[&>svg]:text-gray-800 transition-colors">
                    <svg class="size-6 text-gray-600/90 transition-colors" xmlns="http://www.w3.org/2000/svg" width="24"
                         height="24" viewBox="0 0 24 24">
                        <path fill="currentColor"
                              d="M10 21H5c-1.11 0-2-.89-2-2V5c0-1.11.89-2 2-2h14c1.11 0 2 .89 2 2v5.33c-.3-.12-.63-.19-.96-.19c-.37 0-.72.08-1.04.23V5H5v14h5.11l-.11.11zM7 9h10V7H7zm0 8h5.11L14 15.12V15H7zm0-4h9.12l.88-.88V11H7zm14.7.58l-1.28-1.28a.55.55 0 0 0-.77 0l-1 1l2.05 2.05l1-1a.55.55 0 0 0 0-.77M12 22h2.06l6.05-6.07l-2.05-2.05L12 19.94z"/>
                    </svg>
                </button>
                <button class="cursor-pointer rounded-full size-9 hover:bg-gray-300 inline-flex items-center justify-center hover:[&>svg]:text-gray-800 transition-colors">
                    <svg class="size-6 text-gray-600/90 transition-colors" xmlns="http://www.w3.org/2000/svg" width="20"
                         height="20" viewBox="0 0 20 20">
                        <g fill="currentColor">
                            <circle cx="10" cy="15" r="2"/>
                            <circle cx="10" cy="10" r="2"/>
                            <circle cx="10" cy="5" r="2"/>
                        </g>
                    </svg>
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>