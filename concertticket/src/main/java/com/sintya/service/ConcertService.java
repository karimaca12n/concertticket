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

    public List<Concert> getAllConcerts() {
        return concertRepo.findAll();
    }

    public Concert createConcert(Concert concert) {
        return concertRepo.save(concert);
    }
}
