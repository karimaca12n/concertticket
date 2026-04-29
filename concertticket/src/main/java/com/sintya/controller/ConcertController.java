package com.sintya.controller;

import com.sintya.entity.Concert;
import com.sintya.repository.ConcertRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/concerts")
public class ConcertController {

    @Autowired
    private ConcertRepository concertRepo;

    // ================= CREATE =================
    @PostMapping
    public ResponseEntity<Concert> createConcert(@RequestBody Concert concert) {
        Concert savedConcert = concertRepo.save(concert);
        return ResponseEntity.ok(savedConcert);
    }

    // ================= GET ALL =================
    @GetMapping
    public ResponseEntity<List<Concert>> getAllConcerts() {
        return ResponseEntity.ok(concertRepo.findAll());
    }

    // ================= GET BY ID =================
    @GetMapping("/{id}")
    public ResponseEntity<Concert> getConcertById(@PathVariable Long id) {
        Concert concert = concertRepo.findById(id)
                .orElseThrow(() -> new RuntimeException("Concert not found"));
        return ResponseEntity.ok(concert);
    }

    // ================= UPDATE =================
    @PutMapping("/{id}")
    public ResponseEntity<Concert> updateConcert(
            @PathVariable Long id,
            @RequestBody Concert updatedConcert
    ) {
        Concert concert = concertRepo.findById(id)
                .orElseThrow(() -> new RuntimeException("Concert not found"));

        concert.setConcertName(updatedConcert.getConcertName());
        concert.setArtist(updatedConcert.getArtist());
        concert.setLocation(updatedConcert.getLocation());
        concert.setConcertDate(updatedConcert.getConcertDate());
        concert.setTicketPrice(updatedConcert.getTicketPrice());
        concert.setAvailableSeat(updatedConcert.getAvailableSeat());

        return ResponseEntity.ok(concertRepo.save(concert));
    }

    // ================= DELETE (FIXED) =================
    @DeleteMapping("/{id}")
    public ResponseEntity<String> deleteConcert(@PathVariable Long id) {
        Concert concert = concertRepo.findById(id)
                .orElseThrow(() -> new RuntimeException("Concert not found"));

        concertRepo.delete(concert); // ✅ JANGAN deleteById
        return ResponseEntity.ok("Concert deleted successfully");
    }
}
