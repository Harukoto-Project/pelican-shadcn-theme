import Server from "@mui/icons-material/DnsOutlined"
import Settings from "@mui/icons-material/SettingsOutlined"
import { Button } from "#components/ui/button"

export function TopNavigation({ serversUrl, serversLabel, adminUrl, adminLabel }: {
  serversUrl: string
  serversLabel: string
  adminUrl?: string
  adminLabel: string
}) {
  return (
    <ul className="flex items-center gap-1">
      <li>
        <Button asChild variant="secondary" size="sm" className="h-7 cursor-pointer rounded-md px-2 text-xs">
          <a href={serversUrl} aria-current="page">
            <Server aria-hidden />
            {serversLabel}
          </a>
        </Button>
      </li>
      {adminUrl && (
        <li>
          <Button asChild variant="ghost" size="sm" className="h-7 cursor-pointer rounded-md px-2 text-xs text-muted-foreground">
            <a href={adminUrl}>
              <Settings aria-hidden />
              {adminLabel}
            </a>
          </Button>
        </li>
      )}
    </ul>
  )
}
