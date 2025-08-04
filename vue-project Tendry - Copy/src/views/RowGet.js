import { defineStore } from "pinia";
export const useRowState = 
defineStore('RowState',{
    state: () =>
    (
        {
            selectedRow:null
        }
    ),actions:
    {
        setRow(row)
        {
            this.selectedRow= row;
        }
    }
})
