import { selectMarket } from "../market.mjs";
import regionalPaths from "../regional-paths.json";

export async function onRequest({ request, next }) {
  if (!["GET", "HEAD"].includes(request.method)) return next();

  const url = new URL(request.url);
  const path = url.pathname.replace(/\/$/, "") || "/";
  const prefix = path.match(/^\/(uk|eu|in)(?=\/|$)/)?.[1];
  let page = prefix ? path.slice(prefix.length + 1) || "/" : path;
  const explicitMarket = prefix === "uk" || prefix === "eu" ? prefix : null;
  const choice = url.searchParams.get("market");
  const chosen = (choice === "uk" || choice === "eu") && (!explicitMarket || choice === explicitMarket);
  if (explicitMarket && !chosen) return next();

  if (!regionalPaths.includes(page)) {
    if (prefix !== "in") return next();
    page = "/";
  }

  const saved = request.headers.get("Cookie")?.match(/(?:^|;\s*)faloup_market=(uk|eu)(?:;|$)/)?.[1];
  const market = chosen ? choice : saved || selectMarket(request.cf?.country);
  url.pathname = "/" + market + (page === "/" ? "/" : page + "/");
  url.searchParams.delete("market");

  const headers = new Headers({ Location: url.toString(), "Cache-Control": "private, no-store" });
  if (chosen) headers.set("Set-Cookie", "faloup_market=" + market + "; Max-Age=15552000; Path=/; SameSite=Lax; Secure");
  return new Response(null, { status: 302, headers });
}
