import ArrowDown from "@mui/icons-material/ArrowDownward"
import ArrowRight from "@mui/icons-material/ArrowForward"
import ArrowUp from "@mui/icons-material/ArrowUpward"
import ArrowUpDown from "@mui/icons-material/UnfoldMore"
import Ellipsis from "@mui/icons-material/MoreHoriz"
import Server from "@mui/icons-material/DnsOutlined"
import { Button } from "#components/ui/button"
import {
  DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger,
} from "#components/ui/dropdown-menu"
import {
  Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from "#components/ui/table"
import type { TopControls, TopData } from "../../types/top"

const statusColors: Record<string, string> = {
  success: "bg-emerald-600 dark:bg-emerald-400",
  warning: "bg-amber-500 dark:bg-amber-300",
  danger: "bg-red-600 dark:bg-red-400",
  info: "bg-sky-600 dark:bg-sky-400",
}

export function ServerRows({ data, onSort, onPower, busy }: {
  data: TopData
  onSort: () => void
  onPower: TopControls["power"]
  busy: boolean
}) {
  const { rows, labels, sortDirection, canSort, empty } = data
  const SortIcon = sortDirection === "asc" ? ArrowUp : sortDirection === "desc" ? ArrowDown : ArrowUpDown

  return (
    <Table className="text-[13px]" aria-label={labels.server}>
      <TableHeader className="bg-muted/45">
        <TableRow className="border-border hover:bg-transparent">
          <TableHead className="h-8 w-full px-3 text-muted-foreground" aria-sort={canSort ? (
            sortDirection === "asc" ? "ascending" : sortDirection === "desc" ? "descending" : "none"
          ) : undefined}>
            {canSort ? (
              <button type="button" disabled={busy} onClick={onSort}
                className="inline-flex cursor-pointer items-center gap-1.5 rounded-sm focus-visible:outline-2 disabled:cursor-not-allowed">
                {labels.server}<SortIcon className="size-3" aria-hidden />
              </button>
            ) : labels.server}
          </TableHead>
          <TableHead className="h-8 text-muted-foreground">{labels.status}</TableHead>
          <TableHead className="hidden h-8 text-muted-foreground md:table-cell">{labels.address}</TableHead>
          {[labels.cpu, labels.memory, labels.disk].map((label) => (
            <TableHead key={label} className="hidden h-8 text-right text-muted-foreground lg:table-cell">{label}</TableHead>
          ))}
          <TableHead className="h-8 w-1 px-3"><span className="sr-only">{labels.open}</span></TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        {rows.length === 0 && (
          <TableRow className="border-border hover:bg-transparent">
            <TableCell colSpan={7} className="h-24 p-4 text-center whitespace-normal text-muted-foreground">
              <Server aria-hidden className="mx-auto mb-2 size-4" />
              {empty}
            </TableCell>
          </TableRow>
        )}
        {rows.map((row) => (
          <TableRow key={row.key} className="border-border hover:bg-muted/50">
            <TableCell className="px-3 py-2">
              <a href={row.url}
                className="block max-w-[42vw] cursor-pointer truncate rounded-sm font-medium hover:underline focus-visible:outline-2 md:max-w-sm">
                {row.name}
              </a>
              {row.description && (
                <div className="max-w-[42vw] truncate text-xs text-muted-foreground md:max-w-sm" title={row.description}>
                  {row.description}
                </div>
              )}
            </TableCell>
            <TableCell className="py-2">
              <span className="inline-flex items-center gap-1.5 text-xs text-foreground">
                <span aria-hidden className={`size-1.5 shrink-0 rounded-full ${statusColors[row.statusColor] ?? "bg-zinc-500 dark:bg-zinc-400"}`} />
                {row.status}
              </span>
            </TableCell>
            <TableCell className="hidden py-2 font-mono text-xs text-muted-foreground md:table-cell">{row.address ?? "—"}</TableCell>
            {[row.cpu, row.memory, row.disk].map((value, index) => (
              <TableCell key={index} className="hidden py-2 text-right text-xs text-muted-foreground tabular-nums lg:table-cell">
                {value ?? "—"}
              </TableCell>
            ))}
            <TableCell className="px-2 py-1">
              <div className="flex justify-end">
                {row.actions.length > 0 && (
                  <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                      <Button type="button" size="icon-sm" variant="ghost" className="size-7 cursor-pointer rounded-md"
                        aria-label={`${labels.power}: ${row.name}`}>
                        <Ellipsis aria-hidden />
                      </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent data-haru-menu="" className="rounded-md" align="end">
                      {row.actions.map((action) => (
                        <DropdownMenuItem key={action.name} className="cursor-pointer" onSelect={() => {
                          if (action.name !== "kill" || window.confirm(labels.kill_confirmation)) {
                            onPower(row.key, action.name)
                          }
                        }}>
                          {action.label}
                        </DropdownMenuItem>
                      ))}
                    </DropdownMenuContent>
                  </DropdownMenu>
                )}
                <Button asChild variant="ghost" size="icon-sm" className="hidden size-7 cursor-pointer rounded-md sm:inline-flex">
                  <a href={row.url} aria-label={`${labels.open}: ${row.name}`}><ArrowRight aria-hidden /></a>
                </Button>
              </div>
            </TableCell>
          </TableRow>
        ))}
      </TableBody>
    </Table>
  )
}
