import { createRoot } from "react-dom/client"
import { TopNavigation } from "#components/servers/TopNavigation"
import { ServersTop } from "./pages/ServersTop"
import type { TopData } from "./types/top"

type Wire = {
  $set: (property: string, value: string | number) => Promise<unknown>
  $call: (method: string, ...args: (string | number)[]) => Promise<unknown>
  $dispatchSelf: (event: string, args: { server: number; action: string }) => void
}

const livewire = window as Window & { Livewire?: { find: (id: string) => Wire | undefined } }
const mounted = new Map<HTMLElement, () => void>()

function mountTop() {
  const topVisible = document.querySelector("[data-haru-top]") !== null
  for (const [host, unmount] of mounted) {
    if (!host.isConnected || !topVisible) {
      unmount()
      mounted.delete(host)
    }
  }

  if (!topVisible) return

  for (const host of document.querySelectorAll<HTMLElement>("[data-haru-navigation]")) {
    if (mounted.has(host)) continue

    const { serversUrl, serversLabel, adminUrl, adminLabel } = host.dataset
    if (!serversUrl || !serversLabel || !adminLabel) continue

    const root = createRoot(host)
    root.render(<TopNavigation {...{ serversUrl, serversLabel, adminUrl, adminLabel }} />)
    mounted.set(host, () => root.unmount())
  }

  for (const host of document.querySelectorAll<HTMLElement>("[data-haru-top]")) {
    if (mounted.has(host)) continue

    const state = host.querySelector<HTMLElement>("[data-haru-state]")
    const target = host.querySelector<HTMLElement>("[data-haru-root]")
    const id = host.dataset.componentId
    if (!state || !target || !id) continue

    const root = createRoot(target)
    function wire() {
      const component = livewire.Livewire?.find(id!)
      if (!component) throw new Error("The Pelican server list is unavailable.")
      return component
    }
    function render() {
      const data = JSON.parse(state!.dataset.haruState ?? "{}") as TopData
      root.render(<ServersTop data={data} controls={{
        search: (value) => wire().$set("tableSearch", value),
        sort: () => wire().$call("sortTable", "name"),
        page: (value) => wire().$call("setPage", value, data.pageName),
        perPage: (value) => wire().$set("tableRecordsPerPage", value),
        power: (server, action) => wire().$dispatchSelf("powerAction", { server, action }),
      }} />)
    }
    const observer = new MutationObserver(render)
    observer.observe(state, { attributes: true, attributeFilter: ["data-haru-state"] })
    mounted.set(host, () => {
      observer.disconnect()
      root.unmount()
    })
    render()
  }
}

document.addEventListener("livewire:navigated", mountTop)
mountTop()
