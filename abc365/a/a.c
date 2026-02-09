#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int y;
  int r;
  scanf("%d", &y);
  if (y % 4 != 0) {
	r = 365;
  } else if (y % 4 == 0 && y % 100 != 0) {
	r= 366;
  } else if (y % 100 == 0 && y % 400 != 0) {
	r = 365;
  } else if (y % 400 == 0) {
	r = 366;
  }
  printf("%d\n",r);
  return 0;
}
