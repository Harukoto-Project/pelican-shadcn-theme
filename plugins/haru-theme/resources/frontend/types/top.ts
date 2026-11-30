export type PowerAction = { name: string; label: string }

export type ServerRow = {
  key: number
  name: string
  description: string | null
  address: string | null
  url: string
  status: string
  statusColor: string
  cpu: string | null
  memory: string | null
  disk: string | null
  actions: PowerAction[]
}

export type TopData = {
  rows: ServerRow[]
  search: string | null
  sortDirection: "asc" | "desc" | null
  canSort: boolean
  page: number
  lastPage: number
  pageName: string
  perPage: number
  pageOptions: number[]
  total: number
  empty: string
  labels: Record<string, string>
}

export type TopControls = {
  search: (value: string) => Promise<unknown>
  sort: () => Promise<unknown>
  page: (value: number) => Promise<unknown>
  perPage: (value: number) => Promise<unknown>
  power: (server: number, action: string) => void
}
