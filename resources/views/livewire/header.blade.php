<div>
    <flux:header sticky class=" bg-gradient-to-tl border-b-2 border-zinc-200 dark:border-zinc-700">
        {{-- <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" /> --}}

        <flux:navbar class="me-4">
            <flux:brand href="/jadwal" logo="{{ asset('storage/image/pplg_neskar.png') }}" />
            <flux:heading size="xl" class="dark:text-black">Labify - Information Lab</flux:heading>
            
            
        </flux:navbar>
        
        <flux:spacer />

        <flux:button x-data x-on:click="$flux.dark = ! $flux.dark" icon="moon" variant="subtle" aria-label="Toggle dark mode" />

        <flux:dropdown position="top" align="start">
            <flux:profile name="Muhammad Sultan" avatar:color="auto" />
            
            <flux:menu>
                {{-- kalau ada banyak item, nyalain ini --}}
                {{-- <flux:menu.separator /> --}}

                <flux:menu.item icon="arrow-right-start-on-rectangle">Logout</flux:menu.item>
            </flux:menu>    
        </flux:dropdown>
    </flux:header>

    {{-- MOBILE --}}
    {{-- <flux:sidebar sticky collapsible="mobile" class="lg:hidden bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.header>
            <flux:sidebar.brand
                href="/jadwal"
                logo="{{ asset('storage/image/pplg_neskar.png') }}"
                name="Labify RPL"
            />

            <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.item icon="home" href="#" current>Home</flux:sidebar.item>
            <flux:sidebar.item icon="inbox" badge="12" href="#">Inbox</flux:sidebar.item>
            <flux:sidebar.item icon="document-text" href="#">Documents</flux:sidebar.item>
            <flux:sidebar.item icon="calendar" href="#">Calendar</flux:sidebar.item>

            <flux:sidebar.group expandable heading="Favorites" class="grid">
                <flux:sidebar.item href="#">Marketing site</flux:sidebar.item>
                <flux:sidebar.item href="#">Android app</flux:sidebar.item>
                <flux:sidebar.item href="#">Brand guidelines</flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:sidebar.spacer />

        <flux:sidebar.nav>
            <flux:sidebar.item icon="cog-6-tooth" href="#">Settings</flux:sidebar.item>
            <flux:sidebar.item icon="information-circle" href="#">Help</flux:sidebar.item>
        </flux:sidebar.nav>
    </flux:sidebar> --}}
</div>