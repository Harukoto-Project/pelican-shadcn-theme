import { useEffect, useState } from "react"
import ChevronLeft from "@mui/icons-material/ChevronLeft"
import ChevronRight from "@mui/icons-material/ChevronRight"
import Search from "@mui/icons-material/Search"
import X from "@mui/icons-material/Close"
import { Button } from "#components/ui/button"
import { Input } from "#components/ui/input"
import { NativeSelect, NativeSelectOption } from "#components/ui/native-select"
import { ServerRows } from "#components/servers/ServerRows"
import type { TopControls, TopData } from "../types/top"

export function ServersTop({ data, controls }: { data: TopData; controls: TopControls }) {
  const { labels, search, page, lastPage, perPage, pageOptions, total } = data
  const [query, setQuery] = useState(search ?? "")
  const [busy, setBusy] = useState(false)
  const [error, setError] = useState(false)

  useEffect(() => setQuery(search ?? ""), [search])

  async function update(operation: () => Promise<unknown>) {
    setBusy(true)
    setError(false)
    try {
      await operation()
    } catch {
      setError(true)
    } finally {
      setBusy(false)
    }
  }

  return (
    <div aria-busy={busy}>
      <div className="flex flex-wrap items-center justify-between gap-2 px-3 py-2">
        <form role="search" className="flex w-full gap-1.5 sm:w-auto" onSubmit={(event) => {
          event.preventDefault()
          void update(() => controls.search(query.trim()))
        }}>
          <div className="relative grow sm:w-56">
            <Search className="pointer-events-none absolute top-1/2 left-2.5 size-3.5 -translate-y-1/2 text-muted-foreground" aria-hidden />
            <Input type="search" aria-label={labels.search} placeholder={labels.search} value={query}
              onChange={(event) => setQuery(event.target.value)} className="rounded-md pr-8 pl-8 [&::-webkit-search-cancel-button]:hidden" />
            {query && (
              <Button type="button" variant="ghost" size="icon-sm" aria-label={labels.clear_search}
                disabled={busy} className="absolute top-0.5 right-0.5 size-7 cursor-pointer rounded-sm disabled:cursor-not-allowed"
                onClick={() => {
                  setQuery("")
                  if (search) void update(() => controls.search(""))
                }}>
                <X aria-hidden />
              </Button>
            )}
          </div>
          <Button type="submit" variant="outline" size="sm" disabled={busy}
            className="h-8 cursor-pointer rounded-md bg-card disabled:cursor-not-allowed" aria-label={labels.search}>
            <Search aria-hidden />
          </Button>
        </form>
        <span className="text-xs text-muted-foreground tabular-nums" aria-live="polite">
          {labels.server_count}
        </span>
      </div>
      {error && <p role="alert" className="px-3 pb-2 text-xs text-destructive">{labels.refresh_failed}</p>}
      <ServerRows data={data} busy={busy} onSort={() => void update(controls.sort)} onPower={controls.power} />
      {total > 0 && (
        <div className="flex flex-wrap items-center justify-between gap-2 border-t border-border px-3 py-2">
          <label className="flex items-center gap-2 text-xs text-muted-foreground">
            {labels.per_page}
            <NativeSelect size="sm" value={perPage} disabled={busy}
              className="cursor-pointer rounded-md text-foreground disabled:cursor-not-allowed"
              onChange={(event) => {
                const selected = Number(event.target.value)
                void update(() => controls.perPage(selected))
              }}>
              {pageOptions.map((option) => <NativeSelectOption key={option} value={option}>{option}</NativeSelectOption>)}
            </NativeSelect>
          </label>
          <div className="flex items-center gap-2">
            <span className="text-xs text-muted-foreground tabular-nums">{page} / {lastPage}</span>
            <div className="isolate inline-flex">
              <Button variant="outline" size="icon-sm" type="button" aria-label={labels.previous}
                className="cursor-pointer rounded-md rounded-r-none disabled:cursor-not-allowed"
                disabled={busy || page <= 1} onClick={() => void update(() => controls.page(page - 1))}>
                <ChevronLeft aria-hidden />
              </Button>
              <Button variant="outline" size="icon-sm" type="button" aria-label={labels.next}
                className="-ml-px cursor-pointer rounded-md rounded-l-none disabled:cursor-not-allowed"
                disabled={busy || page >= lastPage} onClick={() => void update(() => controls.page(page + 1))}>
                <ChevronRight aria-hidden />
              </Button>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
