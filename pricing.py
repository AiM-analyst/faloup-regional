"""Regional equivalents of Faloup's published India rates."""

from decimal import Decimal, ROUND_HALF_UP

SOURCE_URL = "https://www.ecb.europa.eu/stats/exchange/eurofxref/shared/pdf/2026/12/20261211.pdf"
SOURCE_DATE = "11 December 2026"
INR_PER_EUR = Decimal("100.0040")
GBP_PER_EUR = Decimal("0.83505")
RATES_INR = {
    "payg": Decimal("2.50"),
    "starter": Decimal("1.75"),
    "monthly": Decimal("4999"),
    "telephony": Decimal("0.25"),
    "number": Decimal("300"),
}
MARKET_CURRENCY = {"uk": ("GBP", "£", GBP_PER_EUR), "eu": ("EUR", "€", Decimal("1"))}


def amount(region, rate, *, unit_rate=False):
    _, symbol, multiplier = MARKET_CURRENCY[region]
    digits = 4 if unit_rate and rate == "telephony" else 3 if unit_rate else 2
    value = (RATES_INR[rate] * multiplier / INR_PER_EUR).quantize(
        Decimal(1).scaleb(-digits), rounding=ROUND_HALF_UP
    )
    return f"{symbol}{value:,.{digits}f}"


def rate_per_pulse(region, rate):
    return RATES_INR[rate] * MARKET_CURRENCY[region][2] / INR_PER_EUR
