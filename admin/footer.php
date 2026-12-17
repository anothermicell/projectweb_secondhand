</main>
</div>
</div>

<script>
  const sidebarToggle = document.getElementById('sidebar-toggle')
  const sidebarPanel = document.getElementById('app-sidebar')
  const sidebarOverlay = document.querySelector('[data-sidebar-overlay]')

  function setSidebarOpen(isOpen) {
    document.body.dataset.sidebar = isOpen ? 'open' : 'closed'
    sidebarToggle.setAttribute('aria-expanded', String(isOpen))

    if (isOpen) {
      // The panel turns visible one frame into the transition, so focus after that
      requestAnimationFrame(() =>
        requestAnimationFrame(() => sidebarPanel.querySelector('a')?.focus()),
      )
    }
  }

  sidebarToggle.addEventListener('click', () => {
    setSidebarOpen(sidebarToggle.getAttribute('aria-expanded') !== 'true')
  })

  sidebarOverlay.addEventListener('click', () => setSidebarOpen(false))
  // The sidebar only slides in below lg, so close it if the window grows past that.
  globalThis.matchMedia('(min-width: 64rem)').addEventListener('change', (mediaEvent) => {
    if (mediaEvent.matches) {
      setSidebarOpen(false)
    }
  })

  document.addEventListener('keydown', (keyboardEvent) => {
    if (keyboardEvent.key === 'Escape' && document.body.dataset.sidebar === 'open') {
      setSidebarOpen(false)
      sidebarToggle.focus()
    }
  })
</script>
  </body>
</html>