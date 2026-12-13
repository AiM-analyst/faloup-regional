import { selectMarket } from "../market.mjs";
import regionalPaths from "../regional-paths.json";

export async function onRequest({ request, next }) {
  const url = new URL(request.url);
  const path = url.pathname.replace(/\/$/, "") || "/";
  if (!["GET", "HEAD"].includes(request.method) || !regionalPaths.includes(path)) return next();
  const choice = url.searchParams.get("market");
  const saved = request.headers.get("Cookie")?.match(/(?:^|;\s*)faloup_market=(global|uk|eu|in)(?:;|$)/)?.[1];
  const chosen = ["global", "uk", "eu", "in"].includes(choice);
  const market = chosen ? choice : saved || selectMarket(request.cf?.country);
  if (market === "global" && !chosen) return next();

  url.pathname = market === "global" ? path : "/" + market + (path === "/" ? "/" : path + "/");
  url.searchParams.delete("market");
  const headers = new Headers({ Location: url.toString(), "Cache-Control": "private, no-store" });
  if (chosen) headers.set("Set-Cookie", "faloup_market=" + market + "; Max-Age=15552000; Path=/; SameSite=Lax; Secure");
  return new Response(null, { status: 302, headers });
}
