"use strict";

const one = (selector, root = document) => root.querySelector(selector);
const all = (selector, root = document) => Array.from(root.querySelectorAll(selector));
const params = new URLSearchParams(location.search);

const marketMenu = one(".market-menu");
const navigation = one("#main-navigation");
const menuButton = one(".menu-toggle");

function toggleNavigation(open) {
  navigation.classList.toggle("is-open", open);
  menuButton.setAttribute("aria-expanded", String(open));
  menuButton.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
}

menuButton?.addEventListener("click", () => {
  const open = menuButton.getAttribute("aria-expanded") !== "true";
  if (open && marketMenu) marketMenu.open = false;
  toggleNavigation(open);
});
marketMenu?.addEventListener("toggle", () => {
  if (marketMenu.open && menuButton) toggleNavigation(false);
});
document.addEventListener("click", (event) => {
  if (marketMenu?.open && !marketMenu.contains(event.target)) marketMenu.open = false;
});
document.addEventListener("keydown", (event) => {
  if (event.key !== "Escape") return;
  if (marketMenu?.open) {
    marketMenu.open = false;
    marketMenu.querySelector("summary").focus();
  } else if (menuButton?.getAttribute("aria-expanded") === "true") {
    toggleNavigation(false);
    menuButton.focus();
  }
});
all("[data-market]", marketMenu ?? document).forEach((link) => {
  link.addEventListener("click", () => {
    const secure = location.protocol === "https:" ? "; Secure" : "";
    document.cookie = "faloup_market=" + link.dataset.market + "; Path=/; Max-Age=15552000; SameSite=Lax" + secure;
    const url = new URL(link.href);
    for (const [key, value] of params) if (key !== "market") url.searchParams.set(key, value);
    url.hash = location.hash;
    link.href = url.href;
  });
});

const transcript = one(".call-transcript-dialog");
if (transcript) {
  one('[aria-haspopup="dialog"]')?.addEventListener("click", () => transcript.showModal());
  one("button", transcript)?.addEventListener("click", () => transcript.close());
}
const regionLabels = { uk: "UK", eu: "EU", in: "India", global: "" };
const region = regionLabels[document.body.dataset.market ?? "global"];
const booking = one(".hosted-booking");
if (booking) {
  const url = new URL(booking.href);
  for (const key of ["plan", "scenario", "industry", "language"]) {
    if (params.has(key)) url.searchParams.set(key, params.get(key));
  }
  if (region) url.searchParams.set("market", region);
  booking.href = url.href;
}

const cookieTrigger = one(".cookie-settings-link");
if (cookieTrigger) {
  const dialog = document.createElement("dialog");
  dialog.className = "market-dialog";
  dialog.setAttribute("aria-labelledby", "site-cookie-title");
  dialog.innerHTML = '<h2 id="site-cookie-title">Cookie preferences</h2><p>This site uses a cookie to remember the region you select. You can clear that preference here.</p><form method="dialog"><button class="action" value="clear">Clear region preference</button> <button value="close">Close</button></form>';
  document.body.append(dialog);
  cookieTrigger.addEventListener("click", () => dialog.showModal());
  dialog.addEventListener("close", () => {
    if (dialog.returnValue === "clear") document.cookie = "faloup_market=; Path=/; Max-Age=0; SameSite=Lax";
    dialog.returnValue = "";
  });
}

all(".trial-sample").forEach((sample) => {
  const audio = one("audio", sample);
  const play = one(".play", sample);
  const slider = one('input[type="range"]', sample);
  if (!audio || !play || !slider) return;
  const icon = one("path", play);
  const originalPath = icon.getAttribute("d");
  const marks = all("button[aria-pressed]", sample);
  const time = one(".transport small", sample);
  let seekVersion = 0;
  let seekableSource;
  const source = audio.src;
  const mediaStatus = document.createElement("span");
  mediaStatus.className = "sr-only";
  mediaStatus.setAttribute("role", "status");
  sample.append(mediaStatus);
  function timestamp(seconds) {
    if (!Number.isFinite(seconds)) return "0:00";
    return Math.floor(seconds / 60) + ":" + String(Math.floor(seconds % 60)).padStart(2, "0");
  }
  function updateAudio() {
    if (Number.isFinite(audio.duration)) slider.max = audio.duration;
    slider.value = audio.currentTime;
    play.setAttribute("aria-label", audio.paused ? "Play sample" : "Pause sample");
    icon.setAttribute("d", audio.paused ? originalPath : "M9 5v14M15 5v14");
    if (time) time.textContent = timestamp(audio.currentTime) + " / " + timestamp(audio.duration);
  }
  function start() {
    audio.play().catch(() => {
      audio.controls = true;
      play.hidden = true;
    });
  }
  async function loadSeekableSource() {
    const response = await fetch(source);
    if (!response.ok) throw new Error("Recording is unavailable");
    const objectUrl = URL.createObjectURL(await response.blob());
    await new Promise((resolve, reject) => {
      const cleanup = () => {
        audio.removeEventListener("loadedmetadata", loaded);
        audio.removeEventListener("error", failed);
      };
      const loaded = () => { cleanup(); resolve(); };
      const failed = () => { cleanup(); reject(new Error("Recording failed to load")); };
      audio.addEventListener("loadedmetadata", loaded);
      audio.addEventListener("error", failed);
      audio.src = objectUrl;
    });
  }
  async function seek(seconds, playAfterSeek) {
    const version = ++seekVersion;
    const resume = playAfterSeek || !audio.paused;
    const end = audio.seekable.length ? audio.seekable.end(audio.seekable.length - 1) : 0;
    try {
      if (seconds > end) {
        seekableSource ??= loadSeekableSource().catch((error) => {
          seekableSource = undefined;
          throw error;
        });
        await seekableSource;
      }
      if (version !== seekVersion) return;
      audio.currentTime = seconds;
      mediaStatus.textContent = "";
      if (resume) start();
    } catch {
      if (version !== seekVersion) return;
      if (audio.src !== source) audio.src = source;
      mediaStatus.textContent = "This chapter is temporarily unavailable. You can play the full recording.";
    }
  }
  for (const event of ["timeupdate", "play", "pause", "ended", "loadedmetadata"]) {
    audio.addEventListener(event, updateAudio);
  }
  play.onclick = () => {
    seekVersion += 1;
    if (audio.paused) start();
    else audio.pause();
  };
  slider.onchange = () => { void seek(Number(slider.value), false); };
  marks.forEach((mark) => {
    mark.onclick = () => {
      const time = mark.getAttribute("aria-label")?.match(/(\d+):(\d+)$/);
      if (!time) return;
      const seconds = mark.dataset.seek ? Number(mark.dataset.seek) : Number(time[1]) * 60 + Number(time[2]);
      marks.forEach((button) => button.setAttribute("aria-pressed", String(button === mark)));
      void seek(seconds, true);
    };
  });
});

const workflows = [
  { name: "Inbound booking", label: "Ask for a later appointment", prompt: "I have Thursday at 3 pm available. Would that work for your follow-up?", replies: ["Yes, Thursday works.", "Do you have a later time?"], outcomes: ["The agent reads back Thursday at 3 pm and asks for confirmation.", "The agent offers 4:30 pm and waits for you to confirm."], check: "Listen for another available time and a confirmation before the booking is made." },
  { name: "Customer support", label: "Ask about an invoice", prompt: "I can help with opening hours or connect you with our accounts team. What do you need today?", replies: ["What time do you close?", "I have a question about an invoice."], outcomes: ["The agent checks the approved hours and tells you when the desk closes.", "The agent offers to route your invoice enquiry to accounts."], check: "Check that the agent routes the query without asking for payment details." },
  { name: "Lead qualification", label: "Arrange a sales callback", prompt: "I can ask our sales team to call you back. What would you like to discuss?", replies: ["I need a wholesale quote.", "Could someone call me after 3 pm?"], outcomes: ["The agent asks which items and quantities the quote should cover.", "The agent records your callback window for sales."], check: "Check that the hand-off captures the request and an agreed callback time." }
];
function makeSelect(button) {
  const select = document.createElement("select");
  select.id = button.id;
  select.className = "market-select";
  for (const workflow of workflows) select.add(new Option(workflow.name, workflow.name));
  button.parentElement.querySelector("select")?.remove();
  button.replaceWith(select);
  return select;
}
const tryPath = document.body.dataset.market === "global" ? "/try-faloup/" : "/" + document.body.dataset.market + "/try-faloup/";
const homepageWorkflow = one("#workflows [role=combobox]");
if (homepageWorkflow) {
  const select = makeSelect(homepageWorkflow);
  select.onchange = () => { location.href = tryPath + "?scenario=" + encodeURIComponent(select.value); };
}

const trial = one(".trial-stage");
if (trial) {
  const select = makeSelect(one('[role="combobox"]', trial));
  const opening = one(".practice-opening", trial);
  const rolePrompt = one("blockquote", opening) || one("p", opening);
  const replies = all(".practice button", trial);
  const live = one(".market-live-trial", trial);
  const result = document.createElement("p");
  result.className = "market-workflow";
  result.setAttribute("role", "status");
  one(".practice", trial).append(result);
  const exercises = all(".trial-exercises button[aria-pressed]");
  const brief = one(".exercise-brief");
  const exerciseStart = one(".trial-exercises .action");
  let exercise = 0;

  function selectWorkflow(workflow) {
    select.value = workflow.name;
    rolePrompt.textContent = workflow.prompt;
    result.textContent = "";
    replies.forEach((button, index) => {
      button.textContent = workflow.replies[index];
      button.onclick = () => { result.textContent = workflow.outcomes[index]; };
    });
    const url = new URL(live.href);
    url.searchParams.set("scenario", workflow.name);
    if (params.has("industry")) url.searchParams.set("industry", params.get("industry"));
    live.href = url.href;
  }
  function selectExercise(index) {
    exercise = index;
    const workflow = workflows[index];
    exercises.forEach((button, i) => button.setAttribute("aria-pressed", String(i === index)));
    const quote = one("blockquote", brief);
    if (quote) quote.textContent = "“" + workflow.replies[1] + "”";
    const note = one("p", brief);
    if (note) note.textContent = workflow.check;
  }
  one(".trial-mode button", trial)?.addEventListener("click", () => select.focus());
  select.onchange = () => selectWorkflow(workflows.find((workflow) => workflow.name === select.value));
  selectWorkflow(workflows.find((workflow) => workflow.name === params.get("scenario")) || workflows[0]);
  exercises.forEach((button, index) => { button.onclick = () => selectExercise(index); });
  if (exerciseStart) exerciseStart.onclick = () => { selectWorkflow(workflows[exercise]); select.focus(); };
}

const campaignFilters = all(".campaign-filters button");
const enquiries = all(".campaign-enquiries li");
campaignFilters.forEach((button, index) => {
  button.onclick = () => {
    campaignFilters.forEach((filter) => filter.setAttribute("aria-pressed", String(filter === button)));
    enquiries.forEach((enquiry) => { enquiry.hidden = index === 1 && !enquiry.textContent.includes("Callback requested"); });
  };
});
const periodButtons = all('button[aria-controls="period-outcomes"]');
const periodData = [
  [120, 33, 45, 18], [14, 3, 6, 2], [20, 6, 7, 3], [17, 4, 8, 2],
  [22, 7, 8, 3], [16, 4, 5, 3], [19, 6, 7, 3], [12, 3, 4, 2]
];
periodButtons.forEach((button, index) => {
  button.onclick = () => {
    const panel = one("#period-outcomes");
    const [total, booked, resolved, callbacks] = periodData[index];
    const answered = booked + resolved + callbacks;
    periodButtons.forEach((period) => period.setAttribute("aria-pressed", String(period === button)));
    one(".performance-period span", panel).textContent = button.getAttribute("aria-label")?.split(",")[0] || "Full week";
    one(".performance-rate-value strong", panel).textContent = Math.round(answered / total * 100) + "%";
    one(".performance-rate-value p", panel).textContent = answered + " of " + total + " calls answered";
    one(".performance-rate-value small", panel).textContent = (total - answered) + " unanswered";
    all(".performance-outcome-list strong", panel).forEach((item, i) => { item.textContent = [booked, resolved, callbacks][i]; });
  };
});
const support = one("#setup-preview");
if (support) {
  const heading = one("header span", support);
  const content = one(".setup-preview-content", support);
  const original = [heading.textContent, content.innerHTML];
  const examples = {
    Knowledge: ["Support desk knowledge", "<p>Use your approved hours, holiday closures and callback rules to answer common enquiries.</p>"],
    "Test call": ["Saturday test call", "<p>Caller: Are you open today?</p><p>Faloup: The desk is closed on Saturdays. Would you like someone to call you on the next working day?</p>"]
  };
  all('input[aria-controls="setup-preview"]').forEach((input) => {
    input.onchange = () => {
      const [name, copy] = examples[input.getAttribute("aria-label")] || original;
      heading.textContent = name;
      content.innerHTML = copy;
    };
  });
}

const priceCalculator = one(".pulse-try input");
if (priceCalculator) {
  const inr = new Intl.NumberFormat("en-IN", { style: "currency", currency: "INR", minimumFractionDigits: 2 });
  const switches = all(".pulse-plan-switch");
  let starter = false;
  function cost(seconds, pulse) {
    return Math.ceil(seconds / pulse) * (pulse / 30) * (starter ? 1.75 : 2.5);
  }
  function updateEstimate() {
    const seconds = priceCalculator.valueAsNumber;
    const amounts = all(".pulse-try dd");
    const note = one(".pulse-try > p");
    if (!Number.isInteger(seconds) || seconds < 1 || seconds > 600) {
      amounts.forEach((amount) => { amount.textContent = "—"; });
      note.textContent = "Enter a call length from 1 to 600 seconds.";
      return;
    }
    const short = cost(seconds, 30);
    const long = cost(seconds, 60);
    amounts[0].textContent = inr.format(short);
    amounts[1].textContent = inr.format(long);
    note.textContent = short === long ? "Both billing intervals cost the same for this call." : "A " + seconds + "-second call costs " + inr.format(long - short) + " less on a 30-second pulse.";
  }
  switches.forEach((group) => all("button", group).forEach((button, index) => {
    button.onclick = () => {
      starter = index === 1;
      switches.forEach((row) => all("button", row).forEach((item, i) => item.setAttribute("aria-pressed", String(i === index))));
      all(".pulse-table tbody tr").forEach((row) => {
        const [sample, ...cells] = row.cells;
        const seconds = Number.parseInt(sample.textContent, 10);
        cells.forEach((cell, i) => {
          const amount = one("strong", cell) || cell.firstElementChild;
          if (amount) amount.textContent = inr.format(cost(seconds, i ? 60 : 30));
        });
      });
      const worked = one(".pulse-worked");
      if (worked) {
        const figures = all("dd, .pulse-worked-total strong", worked);
        const short = 340 * cost(20, 30) + 660 * cost(85, 30);
        const long = 340 * cost(20, 60) + 660 * cost(85, 60);
        if (figures.length >= 3) [short, long, long - short].forEach((value, i) => { figures[i].textContent = inr.format(value); });
      }
      updateEstimate();
    };
  }));
  priceCalculator.addEventListener("input", updateEstimate);
}

const regionalCalculator = one(".market-calculator");
if (regionalCalculator) {
  const input = one("input", regionalCalculator);
  const format = new Intl.NumberFormat(regionalCalculator.dataset.locale, {
    style: "currency", currency: regionalCalculator.dataset.currency
  });
  input.addEventListener("input", () => {
    const valid = input.value !== "" && input.validity.valid;
    for (const plan of ["payg", "starter"]) {
      const rate = Number(regionalCalculator.dataset[plan + "Rate"]);
      const output = one('[data-estimate="' + plan + '"]', regionalCalculator);
      output.textContent = valid ? format.format(Math.ceil(input.valueAsNumber / 30) * rate) : "Enter 1–600 seconds";
    }
  });
}
