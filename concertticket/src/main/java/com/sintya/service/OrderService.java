package com.sintya.service;

import com.sintya.entity.Concert;
import com.sintya.entity.Order;
import com.sintya.entity.User;
import com.sintya.repository.ConcertRepository;
import com.sintya.repository.OrderRepository;
import com.sintya.repository.UserRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class OrderService {

    private final OrderRepository orderRepo;
    private final ConcertRepository concertRepo;
    private final UserRepository userRepo;

    public OrderService(OrderRepository orderRepo,
                        ConcertRepository concertRepo,
                        UserRepository userRepo) {
        this.orderRepo = orderRepo;
        this.concertRepo = concertRepo;
        this.userRepo = userRepo;
    }

    // ================= BUY TICKET =================
    public Order buyTicket(String email, Long concertId, Integer quantity) {

        User user = userRepo.findByEmail(email)
                .orElseThrow(() -> new RuntimeException("User not found"));

        Concert concert = concertRepo.findById(concertId)
                .orElseThrow(() -> new RuntimeException("Concert not found"));

        if (concert.getAvailableSeat() < quantity) {
            throw new RuntimeException("Seat tidak mencukupi");
        }

        // hitung total
        double total = concert.getTicketPrice() * quantity;

        // kurangi seat
        concert.setAvailableSeat(concert.getAvailableSeat() - quantity);
        concertRepo.save(concert);

        Order order = new Order();
        order.setUser(user);
        order.setConcert(concert);
        order.setQuantity(quantity);
        order.setTotalPrice(total);

        return orderRepo.save(order);
    }

    // ================= GET MY ORDERS (USER) =================
    public List<Order> getMyOrders(String email) {

        User user = userRepo.findByEmail(email)
                .orElseThrow(() -> new RuntimeException("User not found"));

        return orderRepo.findByUser(user);
    }

    // ================= GET ALL ORDERS (ADMIN) =================
    public List<Order> getAllOrdersForAdmin(String email) {

        User admin = userRepo.findByEmail(email)
                .orElseThrow(() -> new RuntimeException("User not found"));

        if (!"ADMIN".equals(admin.getRole())) {
            throw new RuntimeException("Access denied");
        }

        return orderRepo.findAll();
    }
}
