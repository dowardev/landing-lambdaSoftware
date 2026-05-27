export function useScrollTo() {
  const scrollTo = (params: { href: string; afterScroll?: () => void }) => {
    const { href, afterScroll } = params
    const id = href.replace('#', '')
    const el = document.getElementById(id)

    if (el) {
      el.scrollIntoView({ behavior: 'smooth' })
    }

    afterScroll?.()
  }

  return { scrollTo }
}
