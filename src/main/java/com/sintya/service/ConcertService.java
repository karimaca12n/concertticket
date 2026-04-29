package com.sintya.service;

import com.sintya.entity.Concert;
import com.sintya.repository.ConcertRepository;
import org.springframework.stereotype.Service;

import java.util.List;

@Service
public class ConcertService {

    private final ConcertRepository concertRepo;

    public ConcertService(ConcertRepository concertRepo) {
        this.concertRepo = concertRepo;
    }

    // ================= GET ALL =================
    public List<Concert> getAllConcerts() {
        return concertRepo.findAll();
    }

    // ================= GET BY ID (UNTUK VIEW) =================
    public Concert getConcertById(Long id) {
        return concertRepo.findById(id)
                .orElseThrow(() -> new RuntimeException("Concert not found"));
    }

    // ================= CREATE (ADMIN) =================
    public Concert createConcert(Concert concert) {
        return concertRepo.save(concert);
    }
}
