// allocatedSlots.js

const allocatedSlots = {
    netBooking: {
      netA: {
        "2024-09-09": ["10:00", "11:00", "15:00"], // Booked slots
        "2024-09-10": ["09:00", "13:00"], // Booked slots
        "2024-09-11": ["12:00", "14:00"] // Booked slots
      },
      netB: {
        "2024-09-09": ["09:00", "16:00"], // Booked slots
        "2024-09-12": ["10:00", "13:00"] // Booked slots
      },
    },
    privateCoaching: {
      coach1: {
        "2024-09-09": ["12:00", "14:00"], // Booked slots
        "2024-09-10": ["10:00", "11:00", "13:00"] // Booked slots
      },
      coach2: {
        "2024-09-10": ["09:00", "15:00"], // Booked slots
        "2024-09-11": ["12:00", "16:00"] // Booked slots
      },
    },
    events: {
      outdoorArea: {
        "2024-09-10": ["09:00", "14:00", "17:00"], // Booked slots
        "2024-09-12": ["10:00", "11:00", "16:00"] // Booked slots
      }
    }
  };
  
  export default allocatedSlots;
  