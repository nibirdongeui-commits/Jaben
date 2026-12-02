# Stakeholder Interview 01

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-01 | Nibir | Interview notes |

- **Date:** 2026-12-01
- **Method:** Proxy interview. A team member who uses ride-hailing apps weekly answered as a passenger stakeholder.
- **Interviewee role:** Regular passenger (university student, Uber/Pathao user)
- **Interviewer:** Nibir

## Questions and answers

1. **How often do you book rides, and for what trips?**
   2 to 4 times a week, mostly to and from campus and at night when buses stop.
2. **How do you book a ride today?**
   Open app, type destination, check price, confirm, wait for a driver, watch the car on the map.
3. **What annoys you most?**
   Long "searching for driver" time, and the price changing after booking.
4. **How important is seeing the fare first?**
   Very. I compare prices before booking. The estimate should be close to the final fare.
5. **How long is too long to wait for a match?**
   About 1 minute to find a driver; more than that I cancel and try another app.
6. **What do you want to see while the driver comes?**
   Driver name, car number, rating, and where the driver is.
7. **What makes you feel safe?**
   Seeing driver details and rating before pickup, and that the trip is recorded.
8. **When do you cancel, and what should happen?**
   When the driver is too far or not moving. I should be able to cancel before pickup without trouble.
9. **Do you rate drivers?**
   Sometimes. Ratings matter if bad drivers get fewer rides.
10. **One feature to add or remove?**
    Add a clear fare breakdown (base, distance, surge). Remove surprise extra charges.

## Requirements derived

| ID | Requirement | Source (Q) | Priority |
|---|---|---|---|
| INT-01 | Passenger sees an estimated fare before booking | Q4 | Must |
| INT-02 | Fare shows a breakdown (base, distance, surge) | Q10 | Should |
| INT-03 | System finds a nearby driver within 60 seconds or tells the passenger | Q5 | Must |
| INT-04 | Passenger sees driver name, vehicle number and rating after matching | Q6, Q7 | Must |
| INT-05 | Passenger sees trip status updates (matched, arrived, in progress, completed) | Q2, Q6 | Must |
| INT-06 | Passenger can cancel before pickup | Q8 | Must |
| INT-07 | Passenger can rate the driver after the trip | Q9 | Should |
| INT-08 | Every trip is stored with time, route and fare | Q7 | Must |
| INT-09 | Final fare equals the estimate unless the route changes | Q3, Q4 | Should |