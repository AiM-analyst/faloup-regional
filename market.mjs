const EU = new Set("AT BE BG HR CY CZ DK EE FI FR DE GR HU IE IT LV LT LU MT NL PL PT RO SK SI ES SE".split(" "));
export function selectMarket(country) {
  if (country === "GB") return "uk";
  if (EU.has(country)) return "eu";
  if (country === "IN") return "in";
  return "global";
}
