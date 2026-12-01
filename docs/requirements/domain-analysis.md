# Domain and Competitor Analysis

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-01 | Rakib | First draft |

## 1. Purpose
Study how existing ride-hailing apps price rides and match drivers, so that Jaben's fare
engine and driver matcher follow common practice. Findings are cited as "DA-xx" sources
in the SRS.

## 2. Apps compared
Uber (global, also in Dhaka), Pathao (Bangladesh), inDrive (global).

Fare amounts change often; numbers below are as reported on the cited page, with its year where known. They show the pricing *model*, not current prices.

## 3. Comparison

| Feature | Uber | Pathao | inDrive |
|---|---|---|---|
| Fare model | Base fare + cost per minute × time + cost per km × distance + booking fee [1]. The upfront price shown at the start is the fare charged [2] | Base fare + per km + per minute. Dhaka bike (2022): base Tk 25, Tk 15/km, Tk 0.50/min, minimum Tk 50 [5]. App shows a fare breakdown [7]; a newer version adds an "Offer your fare" flow [8] | Passenger proposes a price; nearby drivers accept, decline or send a counter-offer [10][11]. The app suggests a recommended price, with caps [12] |
| Surge / peak pricing | Surge multiplier applied to the total fare [3]. In Dhaka the app tells riders when dynamic pricing is on [4] | Dynamic pricing (reported by users) [9]. In 2019, users saw "fare increased due to high demand" [6] | No algorithmic surge; price is agreed between passenger and driver [13] |
| Driver matching | Started with the closest available driver; now "batched matching": waits a few seconds and pairs riders and drivers to cut everyone's average wait, using traffic and geography [14] | Not documented publicly | Request goes to the closest available drivers [15]; passenger chooses among offers by fare, rating, ETA and vehicle [12] |
| ETA shown | Driver sees time and distance to pickup before accepting [16]; riders in Dhaka are not charged to cancel if the driver exceeds the original ETA by over 5 minutes [17] | Real-time journey tracking [7] | Yes, shown per driver offer [12] |
| Cancellation | UberX: fee if the rider cancels more than 2 minutes after the driver accepts [18]. Dhaka (2017): Tk 30 if cancelled more than 5 minutes after a driver is assigned [17] | Not documented publicly | Drivers can skip or decline rides without penalty [12]; passenger cancellation rules not documented publicly |
| Rating | Both sides rate each other 1 to 5 stars after each trip, anonymously; a driver's rating is the average of the last 500 [19] | Passenger rates the journey after the ride [8] | Driver/passenger rating system [11]; ratings shown when choosing a driver [13] |
| Payment | Card, and cash in some cities [20] | Cash to the driver, or iPay, bKash and credit/debit card [7] | Passenger pays the driver directly [21] |

## 4. Findings
| ID | Finding |
|---|---|
| DA-01 | Uber and Pathao show the fare before booking, built from base fare, distance and time [1][2][5]. inDrive instead lets the passenger propose a price [10]. |
| DA-02 | Uber and Pathao raise fares at busy times through surge/dynamic pricing, and Uber tells the rider before they confirm [3][4][9]. |
| DA-03 | Matching starts from nearby available drivers; Uber began with "closest driver" and later moved to batched matching [14][15]. |
| DA-04 | Driver rating is visible and affects trust; inDrive passengers choose drivers partly by rating [12][19]. |
| DA-05 | Passengers can cancel; Uber charges a fee only after a short free window [17][18]. |
| DA-06 | The passenger sees when the driver will arrive (ETA) [12][17]. |

## 5. What Jaben adopts
- Upfront fare estimate: base + per km + per minute, times surge (DA-01, DA-02).
- Surge with a fixed cap so prices stay predictable (DA-02).
- Nearest-driver matching inside a fixed radius, with rating as a tie-breaker (DA-03, DA-04).
- ETA shown after matching (DA-06).
- Free cancellation before pickup (DA-05).

## 6. What Jaben simplifies (and why)
| Real apps | Jaben v1.0 | Why |
|---|---|---|
| Live GPS and road routing | Straight-line (Haversine) distance and simulated driver location | No paid map APIs; 5-day schedule |
| Dynamic surge from live demand | Admin sets one surge value (1.0 to 5.0) | No real demand data |
| Batched matching (Uber) | Nearest driver within 5 km, rating as tie-breaker | Needs traffic data and many drivers; "closest driver" is where Uber started |
| ETA from live traffic | ETA from a fixed 20 km/h city speed | Simple and testable |
| Bargaining (inDrive) | Not supported | Fixed fare is easier to test and explain |
| Card and wallet payment | Cash only, fare recorded | Payment gateway is out of scope |
| Cancellation fee | No fee | Keeps the ride flow simple |

## 7. Sources (all accessed 2026-12-01)
1. TaxiFareFinder, "How is my Uber fare calculated?": https://www.taxifarefinder.com/newsroom/?p=4553
2. Uber Help, "UberX Upfront pricing": https://help.uber.com/h/492220db-ea04-4b6c-bf7c-4b06d254d025
3. TaxiFareFinder, "Uber: How to Calculate Your Fare" (2016): https://www.taxifarefinder.com/newsroom/2016/03/31/uber-how-to-calculate-your-fare/
4. Uber Dhaka, "What is Dynamic Pricing?" (2018): https://www.uber.com/blog/dynamicpricing-dhaka
5. Business Post, "Pathao raises per kilometre bike ride fare by 25% in Dhaka" (2022): https://businesspostbd.com/front/pathao-raises-bike-ride-fare-by-25-2022-08-08
6. bdnews24, "Rideshare customers unhappy with inconsistent fares" (2019): https://bdnews24.com/bangladesh/rideshare-customers-unhappy-with-inconsistent-fares
7. Pathao on the App Store: https://apps.apple.com/us/app/-/id1201700952
8. Pathao on the App Store (release notes): https://apps.apple.com/sk/app/pathao/id1201700952
9. The Business Standard, "Ride-sharing bikers find freedom on two wheels, but survive on thin margins": https://www.tbsnews.net/features/panorama/ride-sharing-bikers-find-freedom-two-wheels-survive-thin-margins-1482786
10. Wikipedia, "inDrive": https://en.wikipedia.org/wiki/InDrive
11. ThePrint, "inDrive empowers riders with fare negotiation": https://theprint.in/ani-press-releases/indrive-empowers-riders-with-fare-negotiation-safety-and-fairness-redefining-urban-mobility/2631950
12. SmartCompany, "Ride-hailing service inDriver launches in Melbourne": https://www.smartcompany.com.au/technology/ride-hailing-service-indriver-melbourne/
13. Top Gear Philippines, "All you need to know about inDrive": https://www.topgear.com.ph/features/feature-articles/indrive-philippines-explainer-a4682-20231214-lfrm
14. Uber, "How does Uber match riders with drivers?": https://www.uber.com/us/en/marketplace/matching/
15. Business Insider, "inDrive is bringing its rideshare haggling business to the US": https://www.businessinsider.nl/get-ready-to-make-a-deal-for-your-ride-indrive-is-bringing-its-rideshare-haggling-business-to-the-us-again/
16. Uber, "Upfront Fares, explained" (driver earnings): https://www.uber.com/ch/en/drive/basics/tracking-your-earnings
17. Uber Dhaka, "Cancellation Fees" (2017): https://www.uber.com/bd/en/blog/cancellation-fees-dhaka/
18. Uber Help, "Review cancellation fee": https://help.uber.com/h/6bec690f-ee35-40ba-96ee-c38a8ae796e0
19. Uber, "How ratings work": https://www.uber.com/no/en/drive/basics/how-ratings-work/
20. Uber, "Cash cancellation": https://www.uber.com/blog/cash-cancellation
21. inDrive Help, "How does inDrive work?": https://indrive.com/help/about-indrive/how-does-indrive-work
