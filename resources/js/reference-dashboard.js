import Alpine from 'alpinejs'

window.Alpine = Alpine

Alpine.data( 'referenceDashboard', () => ( {
    activeTab: 'overview',
    drawerOpen: false,
    previousFocus: null,

    setTab( tab ) {
        this.activeTab = tab
    },

    moveTab( direction ) {
        const tabs = [ 'overview', 'items', 'archive' ]
        const currentIndex = tabs.indexOf( this.activeTab )
        const nextIndex = ( currentIndex + direction + tabs.length ) % tabs.length

        this.focusTab( nextIndex )
    },

    focusTab( index ) {
        const tabs = [ 'overview', 'items', 'archive' ]
        const tab = tabs[ index ]

        this.setTab( tab )
        document.getElementById( `reference-tab-${ tab }` )?.focus()
    },

    openDrawer( event ) {
        this.previousFocus = event.currentTarget
        this.drawerOpen = true
        document.body.classList.add( 'reference-drawer-open' )
        this.$nextTick( () => this.$refs.drawerClose.focus() )
    },

    closeDrawer() {
        if ( !this.drawerOpen ) return

        this.drawerOpen = false
        document.body.classList.remove( 'reference-drawer-open' )
        this.$nextTick( () => this.previousFocus?.focus() )
    },

    trapFocus( event ) {
        const focusable = this.$refs.drawer.querySelectorAll(
            'button:not([disabled]), a[href], input:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )
        const first = focusable[ 0 ]
        const last = focusable[ focusable.length - 1 ]

        if ( !first ) {
            event.preventDefault()
            this.$refs.drawer.focus()
            return
        }

        if ( event.shiftKey && document.activeElement === first ) {
            event.preventDefault()
            last.focus()
        } else if ( !event.shiftKey && document.activeElement === last ) {
            event.preventDefault()
            first.focus()
        }
    },
} ) )

Alpine.start()
