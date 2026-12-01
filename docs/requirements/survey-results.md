# User Survey Results

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-01 | Shakib | Survey results |

- **Method:** Anonymous Google Form, shared in the class group chat and with friends
- **Open:** 2026-12-01, first response 7:44 PM, last response 10:15 PM KST
- **Responses:** 10
- **Limitations:** small, mostly student sample; results show trends, not statistics.

## Results

| Q | Question | Key result |
|---|---|---|
| Q1 | How often do you ride? | 7 of 10 ride weekly or more (5 a few times a week, 2 daily); 2 rarely, 1 a few times a month |
| Q2 | Most-used app | KakaoT 4, Uber 3, Pathao 2, inDrive 1 |
| Q3 | Biggest problem | Long wait for a driver 6, driver cancels 4, price changes after booking 3, safety worries 3, hard to find pickup 2 |
| Q4 | Importance of seeing the fare first (1-5) | Average 4.6; 9 of 10 answered 4 or 5 (seven 5s, two 4s, one 3) |
| Q5 | Want fare breakdown? | Yes 7, No 1, Don't care 2 |
| Q6 | Max wait for a driver | About 2 minutes 6, more than 3 minutes 3, under 30 seconds 1 |
| Q7 | Safety features | Car number 8, live trip tracking 7, driver photo and name 4, driver rating 3, emergency button 3 |
| Q8 | Payment | Card 7, mobile wallet 4, cash 4 |

![Q1 how often](survey/q1.png)
![Q3 biggest problem](survey/q3.png)
![Q4 fare importance](survey/q4.png)
![Q6 wait time](survey/q6.png)
![Q7 safety features](survey/q7.png)

## Requirements derived

| ID | Finding | Requirement / story it supports | Priority |
|---|---|---|---|
| SRV-01 | 9 of 10 rate seeing the fare first as 4 or 5 | US-02, FR-PAS-02 | Must |
| SRV-02 | Long wait is the top problem (6 of 10); 6 of 10 would wait about 2 minutes and only 1 under 30 seconds | US-04, FR-PAS-04 | Must |
| SRV-03 | Car number (8 of 10) and live trip tracking (7 of 10) matter most for safety | US-05, US-06 | Must |
| SRV-04 | 7 of 10 want to see the fare breakdown | US-03 | Should |
| SRV-05 | 4 of 10 prefer mobile wallet and one asked for it; nobody chose "Share trip with a friend" in Q7, so US-14 stays Won't | new / future (mobile wallet payment) | Could |
