const FALOUP_EU = new Set("AT BE BG HR CY CZ DK EE FI FR DE GR HU IE IT LV LT LU MT NL PL PT RO SK SI ES SE".split(" "));

export function selectMarket(country) {
  return FALOUP_EU.has(country) ? "eu" : "uk";
}
