// Generates the original abstract SVG artwork used for the fictional portfolio case studies.
// Run from the wordpress-agency folder:  node scripts/make-artwork.mjs
// No stock photos or third-party images are used anywhere in the theme.
import { mkdirSync, writeFileSync } from "node:fs";

const out = "wp-content/themes/corvane/assets/images";
mkdirSync(out, { recursive: true });

const W = 1200;
const H = 900;

const works = [
  {
    name: "work-terra",
    bg: "#1F3A34",
    body: `<circle cx="820" cy="380" r="260" fill="#D9472B"/><rect x="180" y="520" width="640" height="200" rx="100" fill="#F6F4EF"/><circle cx="300" cy="300" r="70" fill="#F9DED6"/>`,
  },
  {
    name: "work-ledger",
    bg: "#ECE8DF",
    body: `<rect x="160" y="160" width="880" height="580" rx="28" fill="#FFFFFF"/><rect x="220" y="230" width="300" height="28" rx="14" fill="#121214"/><rect x="220" y="290" width="180" height="18" rx="9" fill="#5E5E66" opacity=".5"/>${[0, 1, 2, 3, 4, 5]
      .map((i) => `<rect x="${240 + i * 125}" y="${640 - (90 + ((i * 53) % 260))}" width="70" height="${90 + ((i * 53) % 260)}" rx="10" fill="${i === 4 ? "#D9472B" : "#1F3A34"}"/>`)
      .join("")}`,
  },
  {
    name: "work-bloom",
    bg: "#F9DED6",
    body: `${[0, 1, 2, 3, 4, 5, 6, 7]
      .map((i) => `<ellipse cx="600" cy="450" rx="80" ry="250" fill="#D9472B" opacity=".55" transform="rotate(${i * 22.5} 600 450)"/>`)
      .join("")}<circle cx="600" cy="450" r="70" fill="#121214"/>`,
  },
  {
    name: "work-transit",
    bg: "#121214",
    body: `<path d="M120 700 C 380 700, 380 220, 640 220 S 900 700, 1080 700" stroke="#F6F4EF" stroke-width="24" fill="none" stroke-linecap="round"/><circle cx="120" cy="700" r="34" fill="#D9472B"/><circle cx="640" cy="220" r="34" fill="#F9DED6"/><circle cx="1080" cy="700" r="34" fill="#D9472B"/>`,
  },
  {
    name: "work-harvest",
    bg: "#F6F4EF",
    body: `${[0, 1, 2, 3, 4]
      .map((r) => [0, 1, 2, 3, 4, 5, 6].map((c) => `<circle cx="${210 + c * 130}" cy="${190 + r * 130}" r="${18 + ((r + c) % 4) * 12}" fill="${(r * 7 + c) % 5 === 0 ? "#D9472B" : "#1F3A34"}"/>`).join(""))
      .join("")}`,
  },
  {
    name: "work-north",
    bg: "#D9472B",
    body: `<polygon points="600,150 980,750 220,750" fill="#121214"/><polygon points="600,330 820,750 380,750" fill="#F6F4EF"/><circle cx="930" cy="230" r="60" fill="#F9DED6"/>`,
  },
  {
    name: "hero-orbit",
    bg: "#ECE8DF",
    body: `<circle cx="600" cy="450" r="330" fill="none" stroke="#1212141F" stroke-width="2"/><circle cx="600" cy="450" r="220" fill="none" stroke="#1212141F" stroke-width="2"/><circle cx="600" cy="450" r="120" fill="#121214"/><circle cx="930" cy="450" r="44" fill="#D9472B"/><circle cx="420" cy="275" r="28" fill="#1F3A34"/><rect x="250" y="600" width="210" height="90" rx="45" fill="#FFFFFF"/><circle cx="295" cy="645" r="22" fill="#D9472B"/><rect x="330" y="633" width="100" height="24" rx="12" fill="#121214" opacity=".15"/>`,
  },
];

for (const w of works) {
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" width="${W}" height="${H}"><rect width="${W}" height="${H}" fill="${w.bg}"/>${w.body}</svg>\n`;
  writeFileSync(`${out}/${w.name}.svg`, svg);
}
console.log(`Wrote ${works.length} SVGs to ${out}`);
