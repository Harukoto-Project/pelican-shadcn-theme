const { readFileSync, writeFileSync } = require("node:fs")
const { join } = require("node:path")
const { createElement } = require("react")
const { renderToStaticMarkup } = require("react-dom/server")

const map = JSON.parse(readFileSync(join(__dirname, "material-map.json"), "utf8"))
const icons = new Map()

for (const name of new Set(Object.values(map))) {
  const module = require(`@mui/icons-material/${name}`)
  const markup = renderToStaticMarkup(createElement(module.default ?? module))
  const paths = markup.match(/<svg\b[^>]*>([\s\S]*?)<\/svg>/)?.[1]
  if (!paths) throw new Error(`Material icon ${name} did not render an SVG.`)
  icons.set(name, `<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">${paths}</svg>`)
}

writeFileSync(join(__dirname, "material.generated.json"), JSON.stringify(
  Object.fromEntries(Object.entries(map).map(([original, name]) => [original, icons.get(name)])),
  null,
  2,
) + "\n")
